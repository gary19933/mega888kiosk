// Further reading explains how to check a claim. None of these sources endorses a listing.
const brands = ['WIPO Global Brand Database', 'https://www.wipo.int/en/web/global-brand-database/index'];
const banking = ['Bank Negara Malaysia on unauthorised transactions', 'https://www.bnm.gov.my/en/contact-us/enquiries-or-complaints/enquiries-or-requests/frequently-asked-questions/'];
const codes = ['Bank Negara Malaysia on protecting bank details', 'https://www.bnm.gov.my/financial-consumers/scams-and-fraud/mule-account/'];
const police = ['Royal Malaysia Police guidance on Semak Mule', 'https://www.rmp.gov.my/content/posting-pilihan-scam-alert-semak-dulu-baru-transfer?lang=en'];

export default [
  {
    slug: 'scr888',
    subtitle: 'Licence checks',
    intro: 'An SCR888 certificate may look convincing. Compare its reference number, date and website with the issuer’s own record.',
    sections: [
      {
        id: 'identity', label: 'Certificate details', heading: 'What does an SCR888 certificate identify?',
        paragraphs: [
          'Look for the name of the company on the certificate. If all you can see is SCR888 in large letters, the first question is still open. Who holds the licence?',
          'KioskSupply Malaysia has not verified an operator, a licence or an official website for this entry. We have no confirmed partnership with a business using the name.'
        ]
      },
      {
        id: 'register', label: 'Register search', heading: 'Find the original entry',
        paragraphs: [
          'Write down the issuing authority, reference number and date. Find the authority’s public register independently. A link or QR code in the image may simply take you back to the sender’s copy.',
          'For example, Great Britain’s Gambling Commission lets readers search by company, trading name, domain or account number. It also explains which details businesses supply themselves. Use the register of the authority actually named on the document.'
        ]
      },
      {
        id: 'dates', label: 'Conflicting dates', heading: 'When the dates disagree',
        example: 'A cropped certificate for SCR888 shows an active licence in March. In June, the issuer’s record for that number shows the licence has expired.',
        paragraphs: [
          'The March image could be genuine and still give the wrong impression today. Check whether both records identify the same holder and activity. Save the current entry and the date you checked it.'
        ]
      },
      {
        id: 'limits', label: 'Missing evidence', heading: 'What if the website is missing?',
        paragraphs: [
          'Record the gap precisely. You may have found a company with a licence while its connection to the website remains unclear. Ask the issuer through its published contact route. There is no reason to send a password or bank statement to authenticate a public certificate.'
        ]
      }
    ],
    faqs: [
      ['Does a matching number settle the question?', 'No. Someone can copy a real number onto a different document. Compare the holder, status and covered activity as well.'],
      ['Does an overseas entry confirm permission in Malaysia?', 'No. A foreign record alone cannot establish the position in Malaysia.']
    ],
    sources: [['Gambling Commission business register and field definitions', 'https://www.gamblingcommission.gov.uk/public-register/businesses']]
  },
  {
    slug: 'evo888',
    subtitle: 'Brand identity',
    intro: 'A familiar word or a shared string of digits can suggest a connection. Here is how to test that impression.',
    sections: [
      {
        id: 'identity', label: 'Similar names', heading: 'Which part of Evo888 matched?',
        paragraphs: [
          'A search for Evo888 may return names containing only Evo or only 888. Read the full name on each result before combining information from different pages. Even a close visual match leaves ownership open.',
          'We have not established who owns this name or runs a service under it. No licence or business relationship with KioskSupply Malaysia has been verified.'
        ]
      },
      {
        id: 'records', label: 'Trade mark records', heading: 'Compare the owner and the goods',
        paragraphs: [
          'Start with the exact spelling in the World Intellectual Property Organization’s Global Brand Database. Check the holder’s name, the territory and the goods or services listed. Note the record number so you can find the same result again.',
          'WIPO draws on participating collections. If a relevant market is missing, consult its national or regional trade mark office too.'
        ]
      },
      {
        id: 'comparison', label: 'Worked example', heading: 'Two matches can answer different questions',
        example: 'One search result includes Evo in a software name. Another uses 888 for a clothing label. Neither record names Evo888.',
        paragraphs: [
          'Combining those results creates a connection that neither record supports. File the results separately and leave the owner of the full name unresolved. A matching colour or typeface would add little evidence.'
        ]
      },
      {
        id: 'operator', label: 'Website operator', heading: 'Who is behind the website?',
        paragraphs: [
          'Even an exact trade mark match leaves another question. Which company takes responsibility for the site? Look for a statement from the rights holder identifying the operator and domain. Pause if a stranger uses a familiar logo to request account recovery codes.'
        ]
      }
    ],
    faqs: [
      ['Should I treat Evo 888 and Evo888 as one business?', 'Search both spellings, then compare the legal names and registration numbers behind them. A space cannot answer the ownership question.'],
      ['What if I find no exact record?', 'Keep the result open. Record which databases and spellings you checked and when. A missing result cannot establish that nobody owns the name.']
    ],
    sources: [brands]
  },
  {
    slug: 'ace333',
    subtitle: 'Account terms',
    intro: 'If two help desks refer you to each other, the Ace333 account terms may show who can actually resolve your issue.',
    sections: [
      {
        id: 'identity', label: 'Account provider', heading: 'Who manages an Ace333 account?',
        paragraphs: [
          'Look for the sentence in the terms that names the company providing the account. Then find the clauses about access, corrections and complaints. The brand owner may have delegated account management to another business.',
          'This directory has not verified the operator or licence behind Ace333. KioskSupply Malaysia has no confirmed appointment to act for the service.'
        ]
      },
      {
        id: 'version', label: 'Terms in force', heading: 'Which version applies to the incident?',
        paragraphs: [
          'Compare the date of the problem with the effective date on the terms. Save the dated copy you received, the clause number and the contact details it gives. If the current page has changed, ask for the earlier version through an independently confirmed channel.'
        ]
      },
      {
        id: 'handover', label: 'Support handover', heading: 'When a support team passes you on',
        example: 'An Ace333 help desk says it can receive reports. The account terms assign decisions about disputed entries to a separate service company.',
        paragraphs: [
          'Ask the help desk for a case reference and the name of the team receiving the report. Keep the original submission time. The first reply shows someone received your message. It does not show who can correct the entry.'
        ]
      },
      {
        id: 'report', label: 'Reporting a problem', heading: 'What to include in a report',
        paragraphs: [
          'Give a short timeline, the disputed entry and the outcome you want. Keep copies and remove unrelated personal details. Great Britain’s Gambling Commission offers an example of a complaint process for businesses it regulates.',
          'If you discover an unauthorised bank transaction in Malaysia, contact your bank or call 997 immediately. Make a police report promptly. Do not wait for a help desk reply.'
        ]
      }
    ],
    faqs: [
      ['Does the app publisher manage complaints?', 'Only the relevant service documents can establish that role. Look for the complaints clause and the organisation it names.'],
      ['Should I send my banking password to prove ownership?', 'No. Keep your password, PIN and one-time codes private.']
    ],
    sources: [['Gambling Commission complaints guidance for Great Britain', 'https://www.gamblingcommission.gov.uk/public-and-players/guide/page/how-to-complain'], banking, codes]
  },
  {
    slug: 'lucky-palace',
    subtitle: 'Name checks',
    intro: 'The directory shortens Lucky Palace to LP. A message, receipt or payment request using those initials needs its own check.',
    sections: [
      {
        id: 'identity', label: 'What LP means', heading: 'Does LP always mean Lucky Palace?',
        paragraphs: [
          'Here, LP is shorthand for the Lucky Palace entry. Outside this directory it could describe a different business, a person’s initials or a reference chosen by a sender.',
          'The abbreviation tells us nothing about who operates a service. We have not verified an operator, a gaming licence or a partnership between Lucky Palace and KioskSupply Malaysia.'
        ]
      },
      {
        id: 'alias', label: 'Matching the names', heading: 'Find both names in one document',
        paragraphs: [
          'Look for a dated document from the business that spells out Lucky Palace, defines LP and names the legal entity responsible. Keep the page address and check whether the abbreviation refers to a brand, a product or a company.',
          'If only a forwarded message makes the connection, look for a separate source for the sender’s authority.'
        ]
      },
      {
        id: 'receipt', label: 'Payment references', heading: 'A receipt with two initials',
        example: 'A contact sends an old receipt marked LP and asks you to pay the same account. The receipt names an individual. The contact says the initials prove the account belongs to Lucky Palace.',
        paragraphs: [
          'Read the reference and recipient fields separately. The reference describes the payment. It cannot explain why the recipient is an individual or establish that the person represents a business. Pause the transfer and keep the message.'
        ]
      },
      {
        id: 'checks', label: 'Checking a number', heading: 'Check the number behind the message',
        paragraphs: [
          'In Malaysia, the Royal Malaysia Police provide Semak Mule to check bank accounts and phone numbers for previous scam reports. A search with no reports leaves the sender’s identity unresolved. Never send a one-time code to someone offering to confirm the initials.'
        ]
      }
    ],
    faqs: [
      ['Can I search for LP in this directory?', 'Yes. Search for LP or Lucky Palace to find the same entry here. Other directories may use different abbreviations.'],
      ['What would connect a sender to the business?', 'Look for a current statement from the named company identifying the contact and the task it has authorised them to perform.']
    ],
    sources: [police, ['PDRM Semak Mule', 'https://semakmule.rmp.gov.my/']]
  },
  {
    slug: 'playboy',
    subtitle: 'Affiliation',
    intro: 'A familiar name on a casino listing can suggest a connection to another business. What evidence would support it?',
    sections: [
      {
        id: 'identity', label: 'Directory wording', heading: 'What does the PlayBoy Casino listing establish?',
        paragraphs: [
          'Our catalogue groups the labels PlayBoy and PlayBoy Casino in one entry. You can find the listing under either name. It makes no claim about a connection to any entertainment or media company.',
          'KioskSupply Malaysia has not verified a rights holder, service operator, gaming licence or commercial partnership for this entry.'
        ]
      },
      {
        id: 'rights', label: 'Ownership and use', heading: 'Who owns the name and who can use it?',
        paragraphs: [
          'A trade mark owner can allow another company to use a mark while retaining ownership. WIPO’s guide Making a Mark explains this distinction. A search for the owner is only the first step.',
          'Look for a statement from the owner identifying the company with permission, the product, the territory and the period covered. Check the date before relying on a past campaign.'
        ]
      },
      {
        id: 'scope', label: 'Limits of consent', heading: 'When a genuine announcement falls short',
        example: 'A company announces a clothing collaboration for one season. A separate casino page shares the announcement as evidence of a partnership.',
        paragraphs: [
          'The announcement supports the clothing collaboration. It says nothing about a casino website. To support the second claim, the source would need to connect the rights holder to the relevant company and service.'
        ]
      },
      {
        id: 'service', label: 'Service permission', heading: 'Check the service separately',
        paragraphs: [
          'Permission to display a brand and authority to operate a gambling service answer different questions. Verify any claim about the service with the named regulator. Avoid sharing identity documents with a contact who offers only a logo or promotional image as proof.'
        ]
      }
    ],
    faqs: [
      ['Does the capital B in PlayBoy identify the owner?', 'No. Letter case can help you reproduce a search, but several parties can type the same name.'],
      ['Is the illustration on this page an official brand asset?', 'No. The velvet illusionist is original artwork for this guide. It carries no endorsement from a third party.']
    ],
    sources: [['WIPO, Making a Mark, section on trade mark licensing', 'https://www.wipo.int/edocs/pubdocs/en/wipo_pub_900_1.pdf#page=70'], brands]
  },
  {
    slug: 'roller-casino',
    subtitle: 'Licence scope',
    intro: 'A Roller Casino claim may mention one country, a company in another and a website available in several languages.',
    sections: [
      {
        id: 'identity', label: 'Territory', heading: 'Where does the claimed permission apply?',
        paragraphs: [
          'Separate the company’s registered address, the authority issuing a licence and the location of the customer. Those places can differ. Start with the location named in the actual permission.',
          'We have not confirmed which company operates the Roller Casino entry or whether it holds a licence in any territory. KioskSupply Malaysia has no verified partnership with the service.'
        ]
      },
      {
        id: 'market', label: 'Customer location', heading: 'Why customer location matters',
        paragraphs: [
          'Great Britain’s Gambling Commission explains that its remote gambling requirements cover businesses serving consumers in Great Britain, including businesses based abroad. That example shows why an office address alone cannot answer a question about customers.',
          'The British guidance concerns its own market. It gives no finding about Roller Casino or permission to serve customers in Malaysia.'
        ]
      },
      {
        id: 'currency', label: 'Currency and language', heading: 'What does a ringgit display tell you?',
        example: 'A page shows prices in ringgit and offers Malay language support. Its certificate names a foreign authority and says nothing about Malaysia.',
        paragraphs: [
          'The first two details describe what appears on screen. Neither expands the territory covered by a document. Record the country the certificate actually mentions and leave the Malaysian position unconfirmed.'
        ]
      },
      {
        id: 'activity', label: 'Covered activities', heading: 'Match the activity as well as the country',
        paragraphs: [
          'Check whether the document covers providing software, operating a physical venue or delivering an online service. Compare the holder, activity and dates with the regulator’s own record. If any part is unclear, ask the relevant authority before relying on the claim.'
        ]
      }
    ],
    faqs: [
      ['Does a website loading locally prove authorisation?', 'No. Opening a page shows you can reach it. The applicable authority determines which activities it permits.'],
      ['What if a sender says the licence is worldwide?', 'Ask which authority issued it and where the territorial scope is recorded. Treat the claim as unverified until you find supporting evidence.']
    ],
    sources: [['Gambling Commission guidance on remote gambling in Great Britain', 'https://www.gamblingcommission.gov.uk/licensees-and-businesses/sectors/sector/remote/']]
  },
  {
    slug: 'suncity',
    subtitle: 'Company records',
    intro: 'Several businesses can share a similar name. A registration number helps separate a SunCity company record from a namesake.',
    sections: [
      {
        id: 'identity', label: 'Legal identity', heading: 'Which SunCity business is listed?',
        paragraphs: [
          'The catalogue gives us the name SunCity without a company number or a confirmed website. We cannot identify the business behind the entry from that information alone.',
          'The service operator, licensing position and any relationship with KioskSupply Malaysia remain unverified. A search result for a similarly named company should stay separate until a source connects the two.'
        ]
      },
      {
        id: 'profile', label: 'Company profile', heading: 'What to read in a Malaysian company profile',
        paragraphs: [
          'If the business claims Malaysian registration, ask for its full registered name and number. The Companies Commission of Malaysia describes the details available in a company profile, including incorporation date, status, addresses and nature of business.',
          'Match the number within the same registry. Then use the dates and business description to check whether the document fits the claim.'
        ]
      },
      {
        id: 'timeline', label: 'Conflicting dates', heading: 'Can the dates belong to the same company?',
        example: 'A website says the same SunCity company has run it since 2015. The company number in the footer belongs to an entity incorporated in 2021.',
        paragraphs: [
          'The later date leaves six years unexplained. A previous operator may have used the name earlier. Look for a dated transfer notice or a record identifying the earlier company before attributing that history to the current one.'
        ]
      },
      {
        id: 'domain', label: 'Company and domain', heading: 'Connect the record to the website',
        paragraphs: [
          'Look for the exact domain in a company announcement. Check which regional service the announcement describes, especially if different companies use the name in different markets. A website can copy a registration number. Until the business confirms the connection, keep personal documents and account information private.'
        ]
      }
    ],
    faqs: [
      ['What if SunCity and Sun City return different results?', 'Record the full names and numbers side by side. Keep separate records unless a reliable source explains how they relate.'],
      ['Does active company status establish a gaming licence?', 'No. A company profile describes a registered entity. Any claim about a regulated service needs its own evidence.']
    ],
    sources: [['Companies Commission of Malaysia, company profile information', 'https://www.ssm.com.my/Pages/Product/Company-Information.aspx']]
  }
];
