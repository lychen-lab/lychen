import { APP_PATH, LINK } from '../constants/App';

/** Where a call to action leads, and whether it opens a new tab. */
export interface ActionLink {
  href: string;
  target?: '_blank';
}

export interface AppLinks {
  /** "Offer a space". */
  proposeSpace: ActionLink;
  /** "Find a space". */
  findSpace: ActionLink;
  /** "Contact its owner", from a proposal's page. */
  contact: (proposalUuid: string) => ActionLink;
}

/**
 * The public site's calls to action: to the app once its address is given (`VITE_ESPACE_APP_URL`),
 * to the Tally forms until then, so that the site switches over when the app is in production.
 * An address that is not one, such as an unfilled `${ESPACE_APP_URL}`, counts as none.
 */
export function appLinks(appUrl: string | undefined): AppLinks {
  const base = appUrl?.trim().replace(/\/+$/, '') ?? '';
  if (!/^https?:\/\//.test(base)) {
    const proposeSpace: ActionLink = { href: LINK.LandProposalForm, target: '_blank' };
    const findSpace: ActionLink = { href: LINK.LandRequestForm, target: '_blank' };
    return { proposeSpace, findSpace, contact: () => findSpace };
  }

  return {
    proposeSpace: { href: base + APP_PATH.NewLandProposal },
    findSpace: { href: base + APP_PATH.LandProposals },
    contact: (proposalUuid) => ({ href: base + APP_PATH.LandProposal(proposalUuid) }),
  };
}
