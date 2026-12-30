/**
 * Texts of the question whether the extension may report its installation to us, so that we can
 * inform the administrator about bugs, security problems and important updates of it.
 * scripts/generate-config.mjs adds them to the translation files of each system, so change them
 * only here. "Important updates" are those of the extension; other products belong to `offers`.
 *
 * Nothing may be sent before the administrator agrees; WordPress.org closes a plugin that does.
 * The consent to offers is separate, unticked and names the sender and what is offered (UWG, § 7);
 * the word "offers" has to stay in it, because it is a consent to advertising.
 * Placeholders in braces are filled in by the extension.
 */
export const PRIVACY_URL =
  'https://accessibility-integration.widget.professional-hosting.com/datenschutz.html';

/** Receives the reports, see services/app-server/README.md. */
export const INSTALLATIONS_URL =
  'https://accessibility-app.widget.professional-hosting.com/installations';

export const INSTALLATION_TEXTS = {
  title: { en: 'Security and updates', de: 'Sicherheit und Updates' },
  intro: {
    en: 'Should we inform you by e-mail if your version of the accessibility panel has a bug or a security problem, or if an important update is ready? This is not a newsletter, and you can stop it here at any time. For this, BAUER GROUP receives the data below, your language and a random ID of this installation, and stores them with its service provider HubSpot.',
    de: 'Sollen wir Sie per E-Mail informieren, wenn Ihre Version des Barrierefreiheits-Panels einen Fehler oder ein Sicherheitsproblem hat oder ein wichtiges Update bereitsteht? Das ist kein Newsletter, und Sie können es hier jederzeit beenden. Dafür erhält die BAUER GROUP die folgenden Daten, Ihre Sprache und eine zufällige Kennung dieser Installation und speichert sie bei ihrem Dienstleister HubSpot.',
  },
  website: { en: 'Address of the website', de: 'Adresse der Website' },
  versions: { en: 'Versions', de: 'Versionen' },
  email: { en: 'E-mail address for the notices', de: 'E-Mail-Adresse für die Hinweise' },
  offers: {
    en: 'Please also send me product updates and offers from BAUER GROUP for SaaS, software and IT services by e-mail. Voluntary, and I can unsubscribe at any time.',
    de: 'Bitte senden Sie mir auch Produkt-Updates und Angebote der BAUER GROUP zu SaaS, Software und IT-Services per E-Mail. Freiwillig und jederzeit abbestellbar.',
  },
  privacy: { en: 'Privacy', de: 'Datenschutz' },
  allow: { en: 'Yes, keep me informed', de: 'Ja, informieren Sie mich' },
  decline: { en: 'No, thanks', de: 'Nein, danke' },
  active: {
    en: 'We inform you at {email} about bugs, security problems and important updates.',
    de: 'Wir informieren Sie an {email} über Fehler, Sicherheitsprobleme und wichtige Updates.',
  },
  stop: { en: 'Stop and delete the data', de: 'Beenden und Daten löschen' },
  stopped: {
    en: 'You no longer receive notices, and the data for them has been deleted. If you have confirmed product updates and offers by e-mail, you can unsubscribe through the link in them.',
    de: 'Sie erhalten keine Hinweise mehr, und die Daten dafür wurden gelöscht. Haben Sie Produkt-Updates und Angebote per E-Mail bestätigt, können Sie diese über den Link darin abbestellen.',
  },
  /** After `stop`, if the server cannot be reached. */
  removalOpen: {
    en: 'You no longer receive notices. BAUER GROUP could not be reached, so your data has not been deleted there yet. There will be one more automatic attempt, after a day at the earliest. If you want to be sure, write to dpo@ge.bauer-group.com.',
    de: 'Sie erhalten keine Hinweise mehr. Die BAUER GROUP war nicht erreichbar, Ihre Daten sind dort also noch nicht gelöscht. Es folgt automatisch ein weiterer Versuch, frühestens nach einem Tag. Wenn Sie sichergehen möchten, schreiben Sie an dpo@ge.bauer-group.com.',
  },
  invalidEmail: {
    en: 'Enter a valid e-mail address.',
    de: 'Bitte eine gültige E-Mail-Adresse eingeben.',
  },
  failed: {
    en: 'BAUER GROUP could not be reached. Please try again later.',
    de: 'Die BAUER GROUP war nicht erreichbar. Bitte versuchen Sie es später noch einmal.',
  },
};

/** The question in one sentence, for a message elsewhere in the administration that links to it. */
const QUESTION = {
  en: 'Should BAUER GROUP inform you about bugs, security problems and important updates of the accessibility panel?',
  de: 'Soll die BAUER GROUP Sie über Fehler, Sicherheitsprobleme und wichtige Updates des Barrierefreiheits-Panels informieren?',
};

export const TYPO3_INSTALLATION_TEXTS = {
  declined: {
    en: 'You will not receive any notices. You can change this here at any time.',
    de: 'Sie erhalten keine Hinweise. Sie können das hier jederzeit ändern.',
  },
};

export const DRUPAL_INSTALLATION_TEXTS = {
  question: {
    en: `${QUESTION.en} <a href="{settings}">Answer</a>`,
    de: `${QUESTION.de} <a href="{settings}">Antworten</a>`,
  },
};

/** Magento: the question is a group of settings, a message at the top of the admin leads to it. */
export const MAGENTO_INSTALLATION_TEXTS = {
  question: QUESTION,
  answer: { en: 'Answer the question', de: 'Frage beantworten' },
  notAnswered: { en: 'Not answered yet', de: 'Noch nicht beantwortet' },
  answerLabel: { en: 'Your answer', de: 'Ihre Antwort' },
  offersLabel: { en: 'Product updates and offers', de: 'Produkt-Updates und Angebote' },
  allowHelp: {
    en: '“Yes” sends the data above to BAUER GROUP when you save, together with a random ID and the language of your account, and again when one of the details changes. “No” sends nothing. If you had agreed, “No” ends the notices and deletes your data.',
    de: '„Ja“ sendet beim Speichern die Daten oben an die BAUER GROUP, dazu eine zufällige Kennung und die Sprache Ihres Kontos, und erneut, wenn sich eine Angabe ändert. „Nein“ sendet nichts. Hatten Sie zugestimmt, beendet „Nein“ die Hinweise und löscht Ihre Daten.',
  },
  // Works without consent, because the request says nothing about the site.
  check: {
    en: 'Look for security warnings once a day',
    de: 'Einmal am Tag nach Sicherheitswarnungen sehen',
  },
  checkHelp: {
    en: 'Loads a public list from the website of BAUER GROUP and shows a message in the admin if your version is affected. The request says nothing about your shop; the server only sees its IP address, as with every web request.',
    de: 'Lädt eine öffentliche Liste von der Website der BAUER GROUP und zeigt eine Meldung im Adminbereich, wenn Ihre Version betroffen ist. Die Anfrage sagt nichts über Ihren Shop; der Server sieht nur dessen IP-Adresse, wie bei jedem Abruf im Web.',
  },
};

/**
 * Shopware builds its settings page from config.xml: there is no place for a paragraph or for
 * buttons, so the checkbox itself carries the question and Save is the answer. Not a switch: next to
 * a text of several lines, Shopware squeezes it until nobody can see whether it is on.
 */
export const SHOPWARE_INSTALLATION_TEXTS = {
  checkbox: {
    en: 'Yes, please inform me by e-mail about bugs, security problems and important updates of this extension. For this, the shop sends its address, the versions of the extension and of Shopware, my language, a random ID and the e-mail address below to BAUER GROUP, which stores them at HubSpot.',
    de: 'Ja, bitte informieren Sie mich per E-Mail über Fehler, Sicherheitsprobleme und wichtige Updates dieser Erweiterung. Dafür sendet der Shop seine Adresse, die Versionen der Erweiterung und von Shopware, meine Sprache, eine zufällige Kennung und die folgende E-Mail-Adresse an die BAUER GROUP, die sie bei HubSpot speichert.',
  },
  checkboxHelp: {
    en: 'Voluntary, and not a newsletter. The data is sent when you save, and again when one of these details changes. The address is that of the first storefront. To stop, untick the box and save: BAUER GROUP then deletes the data, and the e-mail address stays only in the field below. Applies to the whole shop; for a single sales channel it has no effect.',
    de: 'Freiwillig und kein Newsletter. Gesendet wird beim Speichern und erneut, wenn sich eine dieser Angaben ändert. Die Adresse ist die der ersten Storefront. Zum Beenden das Häkchen entfernen und speichern: Dann löscht die BAUER GROUP die Daten, und die E-Mail-Adresse bleibt nur noch im Feld unten. Gilt für den ganzen Shop; für einen einzelnen Verkaufskanal hat das Häkchen keine Wirkung.',
  },
  emailHelp: {
    en: 'Filled in from the basic information of the shop. It leaves the shop only if you tick the box. With the box ticked, you can save the settings only with a valid address.',
    de: 'Aus den Stammdaten des Shops übernommen. Sie verlässt den Shop nur, wenn Sie das Häkchen setzen. Mit Häkchen lassen sich die Einstellungen nur mit einer gültigen Adresse speichern.',
  },
  // Notification after the activation, because the settings page does not open by itself.
  question: {
    en: 'Should we inform you about bugs, security problems and important updates? Please answer in the settings of the extension, in the first card.',
    de: 'Sollen wir Sie über Fehler, Sicherheitsprobleme und wichtige Updates informieren? Bitte antworten Sie in den Einstellungen der Erweiterung, in der ersten Karte.',
  },
  // Messages in the administration; with the title at most 255 characters. No contact details: the
  // store does not allow them there.
  reportOpen: {
    en: 'BAUER GROUP could not be reached. The shop tries again after a day.',
    de: 'Die BAUER GROUP war nicht erreichbar. Der Shop versucht es nach einem Tag noch einmal.',
  },
  removalOpen: {
    en: 'BAUER GROUP could not be reached, so your data is not deleted there yet. The shop tries once more after a day. Contact: page “Privacy” in the settings.',
    de: 'Die BAUER GROUP war nicht erreichbar, Ihre Daten sind dort also noch nicht gelöscht. Der Shop versucht es nach einem Tag noch einmal. Kontakt: Seite „Datenschutz“ in den Einstellungen.',
  },
};
