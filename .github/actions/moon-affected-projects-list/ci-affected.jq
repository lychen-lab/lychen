# The projects affected in CI's sense: changed, or depending on such a project,
# recursively, through an edge that a CI task can follow.
#
#   jq -n -f ci-affected.jq <(moon query affected --downstream deep) \
#     <(moon query projects) <(moon task-graph --json)
#
# The first input lists each project and each task moon finds affected, with the
# changed files in it (`files`); the second, each project's dependencies; the
# third, every task with its options and dependencies, internal ones included
# (moon query hides them). Starting from the changed projects, adds every other
# affected project with a dependency that counts on one already found. Outputs
# the ids, sorted.
#
# A project is changed when one of its files is, or one of its `build`'s inputs.
# The second case is a root file that no project holds: a version bump in the
# Yarn catalog changes .yarnrc.yml and yarn.lock only, not the package.json of
# the frontends that bundle the package, so moon finds their build affected (the
# QG rebuilds them) but no project changed, and they would never be redeployed.
#
# moon also turns a dependency on another project's task into a project
# dependency, `"via": "task <project>:<task>"`, and follows it like any other.
# `via` names only the first such task, so the edge is judged from every task
# dependency between the two projects. It does not count when all of them target
# a task with `runInCI: false`: moon never runs that task in CI, nor lets a task
# that runs in CI depend on it, so the edge is local orchestration, as an API's
# `dev` starting common-mailpit:up. Every other edge counts: an explicit
# dependsOn, one inferred from package.json, a dependency on a task that runs in
# CI (a frontend's assets-sync on an asset library's create-symlink-*, an SDK's
# generate-api on its API's export-openapi), or on a `runInCI: skip` one, which
# moon skips but whose relationships it keeps.

input as $affected
| input as $graph
| input as $taskGraph
| ($graph.projects | map({key: .id, value: .}) | from_entries) as $projects
| ([$taskGraph.data[]] | map({key: .target, value: .options.runInCI}) | from_entries) as $runInCI
| def project: split(":")[0];
  # The tasks of another project that each project's tasks depend on:
  # {"<project>": {"<dependency>": ["<dependency>:<task>", …]}}.
  (reduce ($taskGraph.data[] | (.target | project) as $from
      | .deps[]?.target | project as $to | select($to != $from) | [$from, $to, .])
    as [$from, $to, $target] ({}; .[$from][$to] += [$target])) as $taskDeps
| def counts($from; $to):
    any($projects[$from].dependencies[]? | select(.id == $to); .via == null)
    or ($taskDeps[$from][$to] // [] | . == [] or any(.[]; $runInCI[.] != false));
  ($affected.projects // {}) as $reasons
| def spread:
    . as $found
    | [$reasons | to_entries[]
        | select(.key | IN($found[]) | not)
        | select(.key as $id | any($projects[$id].dependencies[]?.id; IN($found[]) and counts($id; .)))
        | .key] as $more
    | if $more == [] then $found else $found + $more | spread end;
  def changed: (.value.files // []) != [];
  [$reasons | to_entries[] | select(changed or .value.other == true) | .key]
  + [$affected.tasks // {} | to_entries[] | select((.key | endswith(":build")) and changed) | .key | project]
  | unique
  | spread
  | sort
