import type frFr from './fr-FR';

export default {
  meta: {
    title: 'Privacy Policy',
    description:
      'How the Lychen association processes your data on espace.lychen.org, in its forms and in the Espace app: data collected, recipients, retention periods and how to exercise your rights.',
  },
  title: 'Privacy Policy',
  last_update: 'Last updated: December 20, 2026',
  sections: [
    {
      title: 'Preamble',
      content:
        'The Lychen association cares about your privacy. This policy tells you how your personal data is processed when you use Espace: the espace.lychen.org website, the forms it links to, and the app.espace.lychen.org application with its API, api.espace.lychen.org.\nIt is drawn up in accordance with Regulation (EU) 2016/679 of 27 April 2016 (GDPR) and the French Data Protection Act of 6 January 1978.',
    },
    {
      title: 'Publisher and data controller',
      content:
        "Espace is published by the Lychen association, a non-profit association governed by the French law of 1 July 1901.\nRegistered office: 1 allée du Trélod, 74000 Annecy, France\nSIREN: 993 140 904 — SIRET: 993 140 904 00018\nPublication director: the association's presidency\nThe data controller is the Lychen association, represented by its presidency.\nContact: contact{'@'}lychen.org",
    },
    {
      title: 'Data Protection Officer (DPO)',
      content:
        "For any question about your data or the exercise of your rights:\nBy email: dpo{'@'}lychen.org\nBy post: Association Lychen — DPO, 1 allée du Trélod, 74000 Annecy, France",
    },
    {
      title: 'The espace.lychen.org website',
      content:
        "The website is informational: it asks for no account and no input. While you browse, technical connection data (IP address, date and time, browser, pages viewed) may be recorded in the server's logs, for the security and proper operation of the site.\nYour display preferences (language, light or dark theme) are stored on your device and sent to no one.\nThe video on the home page is only loaded from YouTube (youtube-nocookie.com, a Google service) if you click to play it: nothing is requested from YouTube before that click.",
    },
    {
      title: 'The “Share my space” and “Find a space” forms',
      content:
        'These two buttons open forms hosted by Tally (tally.so), an online form service. The answers you give there (for instance your name, email address, town, the description of the space you offer or look for) are collected by Tally on behalf of the association, which only uses them to contact you again and put you in touch.\nTally’s privacy policy applies to its service: tally.so/help/privacy-policy.',
    },
    {
      title: 'The Espace app',
      content:
        "The app.espace.lychen.org application is for account holders only. The account is managed by the association's identity service (Zitadel, hosted by the association itself), which keeps your first and last names, email address and roles.\nThe app processes what you publish there: your space listings (title, description, areas, town, altitude, possible activities), your space requests, their state and, where relevant, the reason a listing was not published. Once published, your listings and requests are visible to other signed-in users, with your first and last names. Every listing or request is reviewed by a member of the association (moderation) before it is published.\nThe spaces you add to your favourites are stored on your device only.",
    },
    {
      title: 'Purposes and legal bases',
      content:
        '- Running the website and the app securely: the legitimate interest of the association.\n- Managing your account, publishing and moderating your listings and requests, putting you in touch with other users: performance of the terms of use you accepted.\n- Handling your form answers and emails: steps taken at your request.\n- Playing the YouTube video: your consent, given by clicking the video.\nYour data is subject to no automated decision, no profiling and no commercial use.',
    },
    {
      title: 'Recipients and processors',
      content:
        'The other signed-in users of the app can read your published listings and requests, with your first and last names. Your other data is only accessible to authorised people of the association. It is not sold, rented or transferred.\nProcessors:\n- the host of the website, the app and the API: [To be completed: name, address and phone number of the host];\n- Tally, for the forms;\n- [To be completed: whether a network intermediary (CDN, DDoS protection, Cloudflare for instance) sits in front of the site, and which one].',
    },
    {
      title: 'Transfers outside the European Union',
      content:
        'Playing the video, at your request, sends connection data to Google (YouTube), which may process it outside the European Union.\n[To be completed: where the website, the app, the API and any network intermediary are hosted, and the safeguards of any transfer outside the European Union.]',
    },
    {
      title: 'Retention periods',
      content:
        '- Connection logs: up to 12 months.\n- Form answers and emails: as long as needed to handle your request and put you in touch, then at most 3 years after our last exchange.\n- Account and app content: [To be completed: how long the account and listings are kept after the last sign-in or the deletion of the account].\n- Preferences and favourites stored on your device: until you erase them.',
    },
    {
      title: 'Security',
      content:
        'Exchanges with the website, the app and the API are encrypted (HTTPS). Access to the data is limited to authorised people, and the API only shows an unpublished listing to its author and to the moderators.',
    },
    {
      title: 'Your rights',
      content:
        "You have the right of access, rectification, erasure, restriction, portability and objection, as well as the right to set guidelines for your data after your death. You may withdraw a consent at any time.\nTo exercise them, write to dpo{'@'}lychen.org. Proof of identity may be requested. We answer within one month.",
    },
    {
      title: 'Complaint to the CNIL',
      content:
        'If, after contacting us, you believe your rights are not respected, you may lodge a complaint with the CNIL (the French data protection authority):\nCNIL — 3 place de Fontenoy, TSA 80715, 75334 Paris Cedex 07\nWebsite: www.cnil.fr',
    },
    {
      title: 'Changes to this policy',
      content:
        'This policy may change with Espace, in particular when new features of the app process new data. The date of the last update is at the top of the page.',
    },
    {
      title: 'Contact',
      content:
        "For any question about this policy: contact{'@'}lychen.org, or dpo{'@'}lychen.org for data protection requests.",
    },
  ],
} satisfies typeof frFr;
