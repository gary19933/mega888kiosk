// Local build source. Once imported, authors edit the native Gutenberg blocks directly.
import { readFileSync, writeFileSync } from 'node:fs';
import assert from 'node:assert/strict';
import guidesA from './guides-a.mjs';
import guidesB from './guides-b.mjs';
const registry=JSON.parse(readFileSync(new URL('./catalogue.json',import.meta.url),'utf8'));
const catalogue=registry.slice(2).sort((a,b)=>a.label.localeCompare(b.label,'en'));
const home = '{{ks_home}}', directory = '{{ks_directory}}', mega = '{{ks_mega}}';
const link=(url,label)=>'<a href="'+url+'">'+label+'</a>';
const block=(type, attrs, html)=>'<!-- wp:'+type+(Object.keys(attrs).length?' '+JSON.stringify(attrs):'')+' -->\n'+html+'\n<!-- /wp:'+type+' -->';
const group=(className,children,anchor='')=>block('group',{className,...(anchor?{anchor}:{})},'<div '+(anchor?'id="'+anchor+'" ':'')+'class="wp-block-group '+className+'">'+children.join('\n\n')+'</div>');
const p=(copy,cls='')=>block('paragraph',cls?{className:cls}:{},'<p'+(cls?' class="'+cls+'"':'')+'>'+copy+'</p>');
const h=(text,level=2,anchor='')=>block('heading',{...(level===2?{}:{level}),...(anchor?{anchor}:{})},'<h'+level+' class="wp-block-heading"'+(anchor?' id="'+anchor+'"':'')+'>'+text+'</h'+level+'>');
const faq=(q,a)=>block('details',{},'<details class="wp-block-details"><summary>'+q+'</summary>'+p(a)+'</details>');
const actions=(...links)=>p(links.join(' '),'ks-actions');
const intro=(copy,links=[])=>group('ks-intro',[p(copy),...(links.length?[actions(...links)]:[])]);
const card=(id,label,title,copy,url,cta)=>group('ks-feature ks-'+id,[p(label,'ks-tag'),h(title,3),p(copy),p(link(url,cta),'ks-read')]);
const listing=block('list',{className:'ks-list'},'<ul class="wp-block-list ks-list">'+catalogue.map(item=>block('list-item',{},'<li>'+link('{{ks_'+item.key+'}}',item.label)+'</li>')).join('\n\n')+'</ul>');
const semak='https://semakmule.rmp.gov.my/';
const pdrm='https://www.rmp.gov.my/content/posting-pilihan-scam-alert-semak-dulu-baru-transfer?lang=en';
const nsrc='https://www.rmp.gov.my/faq?lang=en';
const bnm='https://www.bnm.gov.my/en/contact-us/enquiries-or-complaints/enquiries-or-requests/frequently-asked-questions/';
const step=(title,text)=>group('ks-step',[h(title,3),p(text)]);
const pages=[
{
  key:'home',slug:'kiosksupply',title:'KioskSupply Malaysia',image:'home-hornbill.webp',alt:'',
  seo_title:'KioskSupply Malaysia | Gaming platform directory and safety guides',
  meta_description:'Browse 15 gaming platform names with KioskSupply Malaysia. Learn how to check who operates a site, read licence claims and recognise suspicious payment requests.',
  content:[
    intro('Browse 15 gaming platforms. Learn how to check operator details, assess licence claims and spot suspicious payment requests.',[link(directory,'Explore platforms'),link('#about','About us')]),
    group('ks-section ks-guides',[
      h('Featured guides'),
      group('ks-pair',[
        card('directory','Browse all 15','Platform directory','Find a platform by name and see which details to verify.',directory,'View directory'),
        card('mega','Platform guide','Mega888','Check operator claims and spot suspicious top-up requests.',mega,'Read guide')
      ])
    ]),
    group('ks-section ks-about',[
      group('ks-side',[p('About us','ks-label'),h('How we review a listing'),p('KioskSupply Malaysia is a reference for readers researching gaming platforms. We explain what a listing tells you and which details still need evidence.')]),
      group('ks-faq',[
        faq('What does a listing mean?', 'A listing records a name in our directory. It does not confirm ownership, a partnership with KioskSupply Malaysia, or permission to offer services in Malaysia. The character illustrations are original editorial artwork.'),
        faq('How do you check a claim?', 'We look for a named company, an exact website address and a dated record from the relevant authority. If the evidence is missing, the claim stays unverified. See the '+link(directory+'#checklist','verification checklist')+'.'),
        faq('Can I buy credits here?', 'KioskSupply Malaysia provides information only. We do not take deposits, process top-ups or run games. Gambling involves financial risk. Never share a password or one-time code with someone offering credits.'),
        faq('How can I report a suspicious payment?', 'If you suspect fraud, contact your bank immediately or call Malaysia’s National Scam Response Centre on '+link('tel:997','997')+'. Keep the messages and transaction details for a police report. See the '+link(nsrc,'official reporting steps')+'.')
      ])
    ],'about')
  ]
},
{
  key:'directory',slug:'platform-information',title:'Platform directory',image:'directory-owl.webp',alt:'',
  seo_title:'Platform directory and verification checklist | KioskSupply Malaysia',
  meta_description:'Search the KioskSupply Malaysia directory of 15 platform names. Compare the roles of a supplier, operator and agent, and check a platform claim.',
  content:[
    intro('Search 15 gaming platform names and learn what to check before trusting an operator, supplier or agent.',[link('#platforms','Browse all 15'),link('#checklist','How to verify')]),
    group('ks-section ks-catalogue',[h('All platforms'),p('Choose a name to read its guide, or search by platform name.','ks-hint'),listing],'platforms'),
    group('ks-section ks-checks',[
      group('ks-side',[p('Safety guide','ks-label'),h('Verification checklist'),p('A catalogue entry alone cannot establish a partnership or a licence. Check the evidence for each claim separately.')]),
      group('ks-steps',[
        step('Identify the company','A supplier provides software, an operator runs the service and an agent acts on someone else’s behalf. Check the account terms for the company responsible for your account.'),
        step('Match the exact domain','Compare the web address with the one in the company’s own records. A similar name or a copied logo can send you to a different business.'),
        step('Check the scope of a licence','Look up the company in the named regulator’s current register. Compare the domain, service, location and status. Check whether the record covers the specific activity and country in question.'),
        step('Verify any agent relationship','If a third party claims to represent an operator, look for written confirmation from the operator. Use a contact channel you found independently.'),
        step('Pause before sharing details','Never send passwords, PINs or one-time codes. Check suspicious phone numbers and bank accounts using '+link(semak,'PDRM’s Semak Mule')+'. A search with no reports cannot guarantee safety.')
      ])
    ],'checklist'),
    group('ks-section ks-footnote',[h('How to read this directory'),p('A name here does not imply an endorsement. The '+link(mega,'Mega888 guide')+' shows how to separate a catalogue entry from a claim about a particular service.'),p('Safety reference · '+link(pdrm,'Royal Malaysia Police guidance on Semak Mule')+' · Reviewed 14 December 2026','ks-source')])
  ]
},
{
  key:'mega',slug:'mega888',title:'Mega888 safety guide',image:'mega888-dragon.webp',alt:'',
  seo_title:'Mega888 operator claims and payment warning signs | KioskSupply Malaysia',
  meta_description:'Check the company and domain behind a Mega888 claim, recognise suspicious credit or point top-up requests and find Malaysian fraud reporting contacts.',
  content:[
    intro('A Mega888 name or logo can appear in many places. Find out how to check who sent a message and what to do if they ask for money.',[link('#identity','Check a claim'),link('#faq','Read FAQs')]),
    group('ks-section ks-article',[
      group('ks-aside',[p('On this page','ks-label'),p(link('#identity','Platform identity')),p(link('#licence','Licence claims')),p(link('#payments','Payment requests')),p(link('#support','Reporting a scam')),p(link('#faq','FAQs'))]),
      group('ks-story',[
        h('Who operates Mega888?',2,'identity'),
        p('KioskSupply Malaysia lists the name Mega888. We have not verified a legal operator, official domain or app publisher for this entry. We have no evidence of an agency or reseller relationship to report.','ks-opening'),
        p('Start with the company named in the service terms. Compare its full legal name with the app publisher and the company responsible for customer accounts. If they differ, look for a document that explains how the parties are connected.'),
        h('What does a licence badge prove?',2,'licence'),
        p('A badge can be copied. Find the issuing authority independently and check its current register for the company, licence number and domain. Check the services and locations covered. A record for another website cannot establish the status of the one you are viewing.'),
        p('Use the '+link(directory+'#checklist','full verification checklist')+' to compare each part of a claim.'),
        h('A suspicious top-up request',2,'payments'),
        group('ks-example',[p('Illustrative message','ks-label'),p('“I’m your Mega888 agent. Transfer RM100 to my personal account in the next ten minutes to keep your points.”')]),
        p('The sender claims authority, sets a short deadline and asks for payment to a personal account. Pause the conversation. Do not send money, a screenshot of your banking app, or a one-time passcode.'),
        p('Check the phone number or bank account on '+link(semak,'Semak Mule')+', a service from the Royal Malaysia Police. A clear result does not rule out a scam.'),
        h('If you have already sent money',2,'support'),
        p('Contact your bank immediately using its official hotline or call the National Scam Response Centre at '+link('tel:997','997')+'. Save receipts, account details and messages. Make a police report as soon as possible.'),
        p('Sources · '+link(nsrc,'Royal Malaysia Police reporting guidance')+' · '+link(bnm,'Bank Negara Malaysia')+' · '+link(pdrm,'Semak Mule advice')+'<br>Safety guidance reviewed 14 December 2026.','ks-source'),
        h('Frequently asked questions',2,'faq'),
        group('ks-faq',[
          faq('Is KioskSupply Malaysia an official Mega888 agent?','This guide is an editorial reference. We have not verified any appointment or distribution agreement. We do not sell points or accept payments.'),
          faq('Does a Mega888 kiosk listing prove a licence?','No. A kiosk name does not identify a licensed business. Check the operating company and domain against the issuing regulator’s own record.'),
          faq('Can a support agent ask for my OTP?','Never share your one-time passcode, PIN or password. Stop the conversation and contact your bank directly if you have shared any of them.')
        ]),
        p(link(directory,'Back to the platform directory'),'ks-read')
      ])
    ])
  ]
}];
const safe=value=>value.replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;');
const guides=[...guidesA,...guidesB];
assert.equal(guides.length,14);
assert.equal(new Set(guides.map(d=>d.slug)).size,14);
for(const item of registry.slice(3)){
  const draft=guides.find(d=>d.slug===item.slug);
  assert.ok(draft,item.slug);
  const {sections,faqs,sources}=draft;
  assert.equal(sections.length,4);
  assert.equal(new Set(sections.map(s=>s.id)).size,4);
  assert.ok(sections.every(s=>/^[a-z][a-z-]+$/.test(s.id) && s.paragraphs.length));
  assert.ok(sources.length && sources.every(([label,url])=>label&&url.startsWith('https://')));
  const toc=sections.map(s=>p(link('#'+s.id,safe(s.label))));
  const story=sections.flatMap((s,i)=>[
    h(safe(s.heading),2,s.id),
    ...(s.example?[group('ks-example',[p('Illustrative example','ks-label'),p(safe(s.example))])]:[]),
    ...s.paragraphs.map((text,j)=>p(safe(text),i===0&&j===0?'ks-opening':''))
  ]);
  story.push(p('See the '+link(directory+'#checklist','verification checklist')+' for the steps you can use across all 15 platforms.'));
  story.push(p('Further reading · '+sources.map(([label,url])=>link(safe(url),safe(label))).join(' · ')+'<br>References reviewed 14 December 2026.','ks-source'));
  if(faqs.length){
    toc.push(p(link('#faq','FAQs')));
    story.push(h('Frequently asked questions',2,'faq'),group('ks-faq',faqs.map(([q,a])=>faq(safe(q),safe(a)))));
  }
  story.push(p(link(directory+'#platforms','Back to the platform directory'),'ks-read'));
  pages.push({
    key:item.key,slug:item.slug,title:item.name+' '+draft.subtitle,image:item.file,alt:'',
    seo_title:item.title+' | KioskSupply Malaysia',meta_description:item.meta,
    content:[
      intro(safe(draft.intro),[link('#'+sections[0].id,'Read guide'),faqs.length?link('#faq','Read FAQs'):link('#'+sections.at(-1).id,'Information status')]),
      group('ks-section ks-article',[group('ks-aside',[p('On this page','ks-label'),...toc]),group('ks-story',story)])
    ]
  });
}
for(const field of ['slug','key','title','image','seo_title','meta_description'])assert.equal(new Set(pages.map(p=>p[field])).size,17,field);
const quote=s=>"'"+s.replaceAll("'","\\'")+"'";
const cataloguePhp=registry.map(({key,slug,label,name,hue,related})=>'    '+quote(key)+' => ['+Object.entries({slug,label,name,hue}).map(([k,v])=>quote(k)+' => '+quote(v)).join(', ')+", 'related' => ["+related.map(quote).join(', ')+"]],").join('\n');
writeFileSync(new URL('../wordpress/kiosksupply-section/catalogue.php',import.meta.url),"<?php\n// Generated by scripts/content.mjs from the section page map.\nif (!defined('ABSPATH') && PHP_SAPI !== 'cli') exit;\nreturn [\n"+cataloguePhp+"\n];\n");
writeFileSync(new URL('../wordpress/kiosksupply-import/pages.json',import.meta.url), JSON.stringify(pages.map(page=>({...page,content:page.content.join('\n\n')})),null,2)+'\n');
