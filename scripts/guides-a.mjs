// References support the checking methods. Neither names nor illustrations identify an operator.
const apps = ['Google Play Help on finding developer details', 'https://support.google.com/googleplay/answer/113418?hl=en'];
const phishing = ['FTC guidance on phishing', 'https://consumer.ftc.gov/articles/how-recognize-avoid-phishing-scams'];
const companies = ['Companies Commission of Malaysia company profiles', 'https://www.ssm.com.my/Pages/Product/Company-Information.aspx'];
const register = ['Gambling Commission business register in Great Britain', 'https://www.gamblingcommission.gov.uk/public-register/businesses'];
export default [
  {
    slug:'pussy888', subtitle:'Identity checks',
    intro:'A familiar Pussy888 logo can appear on unrelated pages. Compare the publisher, website and support address behind each listing.',
    sections:[
      {id:'identity', label:'Copied listings', heading:'What can a copied logo hide?', paragraphs:[
        'A kiosk page can reproduce the colours, screenshots and wording of another listing while replacing just one detail, such as the address behind a support button.',
        'KioskSupply Malaysia lists the name Pussy888. We have no verified operator, app publisher or official domain for this entry. A visual match alone cannot fill those gaps.'
      ]},
      {id:'publisher', label:'Publisher details', heading:'Start with the publisher’s own record', paragraphs:[
        'If a page claims to represent an app on Google Play, find the listing independently. Open App support and note the developer name, contact email and website, if given. Save the listing address and the date.',
        'Compare those details with the kiosk page. A developer can use a different company to provide support. Look for a published statement from the developer that identifies that company and its role.'
      ]},
      {id:'comparison', label:'Conflicting details', heading:'Two listings, one changed address', example:'Two Pussy888 pages show the same cat emblem and opening paragraph. One gives the publisher’s support email. The other directs every enquiry to a private messaging account.', paragraphs:[
        'You can document exactly what changed. The publisher’s listing supports the first contact address. It says nothing about the private account. Leave that second contact unconfirmed and avoid sending personal details.'
      ]},
      {id:'missing', label:'Missing evidence', heading:'What if the original listing is missing?', paragraphs:[
        'Record where you saw the claim and which source you could not find. A screenshot of an old listing cannot confirm who controls an address today. You can make this assessment without installing a file.'
      ]}
    ],
    faqs:[
      ['Does the same logo prove a kiosk is authorised?', 'No. Only evidence connecting that specific kiosk to the business can support the claim.'],
      ['Does a different contact prove a page is fake?', 'No. It is a discrepancy to check with the publisher through a channel you found independently.']
    ],
    sources:[apps,phishing]
  },
  {
    slug:'918kiss', subtitle:'Account terms',
    intro:'Who handles an account labelled 918Kiss? Look for the company named in the agreement and the date those terms took effect.',
    sections:[
      {id:'account',label:'Account company',heading:'Which company is responsible for the account?',paragraphs:[
        'Start with the opening paragraph of the service terms. Look for the full name after phrases such as “your agreement is with” or “we refer to”. Read the definitions if the opening paragraph uses only the 918Kiss name.',
        'An app publisher, a payment processor and the business responsible for the account may each appear in a different section. Write down which job the document gives to each company.'
      ]},
      {id:'terms',label:'Dated terms',heading:'Keep the date with the clause',paragraphs:[
        'Save the page address, version and effective date. If the agreement offers different terms by country, note which version you read. The date you downloaded a document may be months after it took effect.',
        'Find the complaints section next. Does it name the same company, a department or a separate business that receives correspondence?'
      ]},
      {id:'changes',label:'Changed names',heading:'When two versions name different parties',example:'A January agreement names Company A as the account provider. A June help page tells readers to send questions to Company B. Both pages use the 918Kiss heading.',paragraphs:[
        'Company B could handle messages while Company A still runs accounts. To establish a transfer, look for updated account terms or a notice identifying both parties and the date responsibility changed.'
      ]},
      {id:'status',label:'Information status',heading:'Information status',paragraphs:[
        'KioskSupply Malaysia has not verified an account operator, domain, licence or agency relationship for this entry. We list 918Kiss as a directory name.',
        'For a Malaysian company, compare the name and registration number with its company profile. That confirms which business the document names. A separate record would be needed to connect the business to this service.'
      ]}
    ],
    faqs:[], sources:[companies,register]
  },
  {
    slug:'joker-gaming', subtitle:'Supplier roles',
    intro:'Who makes the software, who distributes it and who handles accounts? A Joker Gaming credit may answer just one of those questions.',
    sections:[
      {id:'provider',label:'Software provider',heading:'What does a software credit tell you?',paragraphs:[
        'A credit inside a game can identify the studio that made it. A catalogue can also name a business that supplies the software to another company. Neither detail tells you by itself who handles a customer complaint.',
        'KioskSupply Malaysia has not established which companies, if any, supply, distribute or operate a service under this Joker Gaming listing.'
      ]},
      {id:'distributor',label:'Distributor',heading:'Who can distribute the software?',paragraphs:[
        'A distributor makes software available to other businesses under an agreement. Look for an announcement from the supplier that names the distributor, the product and the markets covered.',
        'A reference to one title or one country leaves the position for other titles and countries open. Check when the agreement began and whether it still applies.'
      ]},
      {id:'operator',label:'Account operator',heading:'Who handles customer accounts?',example:'A game credits Studio A. A catalogue names Distributor B. The account agreement says Company C handles balances and complaints.',paragraphs:[
        'If you are checking who deals with an account dispute, start with Company C and its complaints clause. The credit for Studio A and the catalogue entry for Distributor B answer different questions.'
      ]},
      {id:'evidence',label:'Evidence by role',heading:'Check the activity named in the record',paragraphs:[
        'Great Britain’s Gambling Commission discusses supplying software separately from providing facilities for gambling. Its guidance illustrates why the activity matters. It cannot establish the status of a business in Malaysia.',
        'Keep a separate note for each role. Where the only evidence is a logo in a catalogue, leave all three roles unconfirmed.'
      ]}
    ],
    faqs:[
      ['Can one company perform several roles?', 'Yes. Look for evidence supporting each activity, even when the same company appears twice.'],
      ['Does a list of games establish a distribution agreement?', 'No. A list identifies titles someone chose to display. The supplier would need to confirm the relationship.']
    ],
    sources:[['Gambling Commission guidance on software supply and operating licences','https://www.gamblingcommission.gov.uk/licensees-and-businesses/guide/page/when-is-a-licence-required']]
  },
  {
    slug:'live22', subtitle:'Support checks',
    intro:'A message claims to be from Live22 support. Check the sender independently before you follow a link or share any details.',
    sections:[
      {id:'message',label:'Unexpected messages',heading:'What is the sender asking you to do?',paragraphs:[
        'Read the request before looking at the profile picture. An unsolicited message asking you to pass on a verification code, approve a bank notification or install an app is a reason to stop.',
        'We have no confirmed Live22 support number, account or domain for this directory entry. Someone who quotes our listing has provided no evidence that they represent the business.'
      ]},
      {id:'channel',label:'Contact channels',heading:'Check the channel outside the conversation',paragraphs:[
        'Close the message. Use a contact method you previously established with the organisation, or an independently verified publisher record. Compare the entire address or account handle, including the spelling after the @ sign.',
        'If you cannot establish a separate contact route, leave the message unanswered. A second number supplied by the same sender is still part of the original request.'
      ]},
      {id:'code',label:'Verification codes',heading:'Keep a one-time code private',example:'“Live22 support here. Your account will close in five minutes. Send the six digits that just arrived so I can cancel the closure.”',paragraphs:[
        'A real code can arrive during a false conversation. The sender may have triggered a sign-in attempt. Never pass on the code. Save the message and sender details without including the code in a screenshot you share.'
      ]},
      {id:'report',label:'Reporting fraud',heading:'If you shared banking details or sent money',paragraphs:[
        'Contact your bank immediately using the number on your card or its official website. In Malaysia you can also call the National Scam Response Centre on 997. Keep transaction references and messages and make a police report as soon as possible.'
      ]}
    ],
    faqs:[
      ['What if the message includes my real name?', 'A name can come from many sources. It cannot authenticate a support account.'],
      ['Should I send a screenshot of my banking app?', 'No. It can expose account details or notifications. Use your bank’s own reporting channel.']
    ],
    sources:[['Bank Negara Malaysia on unauthorised transactions','https://www.bnm.gov.my/en/contact-us/enquiries-or-complaints/enquiries-or-requests/frequently-asked-questions/'],['FTC guidance on verification codes','https://consumer.ftc.gov/consumer-alerts/2024/03/whats-verification-code-why-would-someone-ask-me-it']]
  },
  {
    slug:'newtown', subtitle:'Name checks',
    intro:'Newtown can refer to more than one business. A registration number, website and dated record can help you tell them apart.',
    sections:[
      {id:'name',label:'Directory name',heading:'Which Newtown does the directory mean?',paragraphs:[
        'This entry records the name Newtown from the KioskSupply Malaysia catalogue. We have no verified company number, domain or app publisher that connects the name to a specific operator.',
        'A search result for a business with Newtown in its name might describe a different organisation altogether. Keep each candidate separate until you find a record connecting it to the service.'
      ]},
      {id:'profile',label:'Company profile',heading:'Match the full company name and number',paragraphs:[
        'Start a row for each company. Copy the full legal name, including its ending, the country of registration and the registration number. Note the source and date beside each row.',
        'For a Malaysian company, the Companies Commission of Malaysia provides company profiles. Compare the registration details and registered address. If a former name appears, check when the change took effect.'
      ]},
      {id:'website',label:'Website match',heading:'Which company names the website?',example:'A search finds two companies with Newtown in their names. The terms on a website give the first company’s address but show the second company’s registration number.',paragraphs:[
        'Avoid combining those details into one profile. Record the conflict and look for a dated statement from the company that identifies the website. A shared address alone cannot explain why the numbers differ.'
      ]},
      {id:'publisher',label:'App publisher',heading:'Keep the app publisher in a separate field',paragraphs:[
        'If a listing credits a developer, compare its published website and contact details with the company record. A developer may build software for several customers. Look for a statement explaining which company is responsible for this particular service.'
      ]}
    ],
    faqs:[
      ['Can two businesses use similar names?', 'Yes. Compare the full registered names, countries and registration numbers before treating two references as a match.'],
      ['Does an old trading name settle the question?', 'It may explain an older document. You still need to connect the business to the website and the relevant date.']
    ],
    sources:[companies,['SSM e-Info company information service','https://www.ssm.com.my/Pages/Buy_Corporate_Information/e-Info.aspx']]
  },
  {
    slug:'king855', subtitle:'Licence scope',
    intro:'A licence badge beside King855 may cover a different activity. Check who holds the licence, what it covers and when it applies.',
    sections:[
      {id:'claim',label:'The claim',heading:'What exactly does the King855 claim say?',paragraphs:[
        'Write down the activity the page claims a company can carry out. Supplying software to another business and operating customer accounts are different activities. The single word “licensed” leaves that distinction open.',
        'KioskSupply Malaysia has not confirmed a licence holder, operator or authorised website for King855. The following checks show what evidence a claim would need.'
      ]},
      {id:'record',label:'Register fields',heading:'Read the regulator’s current entry',paragraphs:[
        'Find the authority named on the badge independently. Search its own register for the stated reference number. Compare the legal name, status, activities and applicable dates. Check for trading names and website addresses if the register includes them.',
        'Great Britain’s Gambling Commission is one example of a register with several search fields. Its records concern its own jurisdiction. They cannot demonstrate permission for the same activity in Malaysia.'
      ]},
      {id:'activity',label:'Activity mismatch',heading:'When the company matches but the activity differs',example:'A page says a company can run customer accounts. On 10 June, the regulator’s record for that company lists only the supply of software. The reference numbers match.',paragraphs:[
        'Record the narrow result. You found a software entry on 10 June. The claim about running accounts remains unsupported by that record. A date and an exact activity make this finding easy to check again.'
      ]},
      {id:'limits',label:'Unresolved details',heading:'What if the record leaves something out?',paragraphs:[
        'Check the regulator’s explanation of the fields it publishes. If the register omits website addresses, ask the authority through its published contact channel. Keep the connection to the domain unverified until you receive evidence.'
      ]}
    ],
    faqs:[
      ['Does an active status cover every service?', 'No. Read the permitted activities and any restrictions attached to the entry.'],
      ['Can a screenshot prove the licence is still current?', 'A screenshot shows what someone captured at one point. Check the live record and note today’s date.']
    ],
    sources:[register,['Gambling Commission guidance on software activities','https://www.gamblingcommission.gov.uk/licensees-and-businesses/licences-and-fees/sector/gaming-machines-and-software']]
  },
  {
    slug:'xe88', subtitle:'Domain checks',
    intro:'A single extra character can change a Xe88 web address. Compare the full domain with the publisher’s record before trusting a link.',
    sections:[
      {id:'domain',label:'Website address',heading:'Where did the Xe88 address come from?',paragraphs:[
        'Keep the address you received separate from any address you find independently. Label each one with its source, such as a message, an app listing or a company notice. An address copied across several chat groups may trace back to one sender.',
        'KioskSupply Malaysia has no verified Xe88 website, app publisher or operator for this entry. The addresses below are fictional examples.'
      ]},
      {id:'spelling',label:'Spelling changes',heading:'Compare the address one character at a time',example:'A publisher record shows xe88.example. A message displays the same words on its button, but the address behind it reads xe888.example. Count the eights.',paragraphs:[
        'The extra digit changes the domain. The caption on a button can say anything. If you cannot inspect the address safely without opening the link, leave it alone and use an independently established contact route.'
      ]},
      {id:'subdomains',label:'Extra words',heading:'Check which name comes last',paragraphs:[
        'In the fictional address xe88.supportdesk.example, the word xe88 is a subdomain of supportdesk.example. Its position on the left does not establish that the site belongs to the publisher of xe88.example.',
        'Text after the first slash following the hostname can contain a familiar brand too. It is a path on that site.'
      ]},
      {id:'publisher',label:'App publisher',heading:'Match the publisher to the domain',paragraphs:[
        'For a claimed Google Play app, open App support from the independently located store listing. Compare the developer’s name, website and email with the address in the message. If a support contractor uses a different domain, look for the publisher’s confirmation of that arrangement.'
      ]}
    ],
    faqs:[
      ['Do I need to visit a suspicious address to check it?', 'No. Use independent records and avoid opening unfamiliar links.'],
      ['Is a matching name in the page title enough?', 'No. A page title is separate from the web address and can be copied.']
    ],
    sources:[apps,phishing,['IANA reserved example domains','https://www.iana.org/domains/reserved']]
  }
];
