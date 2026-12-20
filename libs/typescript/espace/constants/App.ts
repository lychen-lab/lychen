export const LINK = {
  LandRequestForm: 'https://tally.so/r/D4DPME',
  LandProposalForm: 'https://tally.so/r/b5ryEZ',
} as const;

/** The pages of the app (espace-app) the public site leads to, from the app's address. */
export const APP_PATH = {
  NewLandProposal: '/my-land-proposals/new',
  LandProposals: '/land-proposals',
  LandProposal: (id: string) => `/land-proposal/${encodeURIComponent(id)}`,
} as const;
