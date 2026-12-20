import type frFr from './fr-FR';

export default {
  meta: {
    title: 'How it works',
    description:
      'Offer a growing space or find one with Espace: the steps, from the listing to the meeting, and answers to frequently asked questions.',
  },
  title: 'How does it work?',
  intro:
    'Espace connects people who have a place to share — land, a garden, an orchard, a cellar or a greenhouse — with people who want to grow food. The Lychen association supports every connection.',
  steps_title: 'From the listing to the meeting',
  steps: [
    {
      title: 'Describe your space or your search',
      content:
        'As an owner, you present the place you want to share; as a gardener, you describe the space you are looking for. For now, this goes through a short form.',
    },
    {
      title: 'The association reviews every listing',
      content:
        'A member of the association checks every listing before it is published, so that it is clear and true to the spirit of the project.',
    },
    {
      title: 'You are put in touch',
      content:
        'When a search matches a space, the association puts you in touch to arrange a first meeting.',
    },
    {
      title: 'You grow together',
      content:
        'You agree on the rules together: access to the place, upkeep, sharing the harvest, duration.',
    },
  ],
  faq_title: 'Frequently asked questions',
  faq: [
    {
      question: 'Is it free?',
      answer:
        'Yes. Espace is a non-profit project: it is free, for owners as well as for the people who grow food.',
    },
    {
      question: 'What places can be offered?',
      answer:
        'Land, a garden, an orchard, a cellar, a greenhouse, a rooftop… any place where something can grow, however small.',
    },
    {
      question: 'Will my address be published?',
      answer:
        'No. A listing shows the town, never the exact address: you only give it to the person you are put in touch with.',
    },
    {
      question: 'Do I need an account?',
      answer:
        'Not for now: the forms are enough. An app, to publish a listing and follow your connections yourself, is on its way; it will require an account.',
    },
    {
      question: 'Who is behind Espace?',
      answer:
        'The Lychen association, based in Annecy, which builds tools for food autonomy and social ties.',
    },
    {
      question: 'How can I contact you?',
      answer: "By email, at contact{'@'}lychen.org.",
    },
  ],
  cta_title: 'Ready to start?',
} satisfies typeof frFr;
