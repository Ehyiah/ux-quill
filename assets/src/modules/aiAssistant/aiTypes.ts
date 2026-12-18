export type AiFeature =
  | 'rewrite'
  | 'translate'
  | 'grammar'
  | 'generate'
  | 'summarize'
  | 'toc'
  | 'synonym';

export type RewriteStyle = 'formal' | 'casual' | 'concise' | 'expanded';

export type SummaryFormat = 'paragraph' | 'bullets';

export interface GrammarSuggestion {
  original: string;
  suggestion: string;
  explanation?: string;
  offset: number;
  length: number;
}

export interface SynonymResult {
  word: string;
  score?: number;
}

export type AiProviderType = 'api' | 'transformers' | 'wllama';

export type UiLanguage = 'en' | 'fr' | 'de' | 'es';

export interface AiLabels {
  featureRewrite: string;
  featureTranslate: string;
  featureGrammar: string;
  featureGenerate: string;
  featureSummarize: string;
  featureToc: string;
  featureSynonym: string;

  descRewrite: string;
  descTranslate: string;
  descGrammar: string;
  descGenerate: string;
  descSummarize: string;
  descToc: string;
  tocNoHeadings: string;
  descSynonym: string;
  selectionRequired: string;

  panelTitle: string;
  groupEdit: string;
  groupCreate: string;
  groupAnalyze: string;

  rewriteStyleTitle: string;
  rewriteFormal: string;
  rewriteFormalDesc: string;
  rewriteCasual: string;
  rewriteCasualDesc: string;
  rewriteConcise: string;
  rewriteConciseDesc: string;
  rewriteExpanded: string;
  rewriteExpandedDesc: string;
  rewriteStyleLabel: string;

  translateTargetTitle: string;

  grammarDescription: string;
  grammarNoContent: string;
  grammarNoIssues: string;

  generateTitle: string;
  generateDesc: string;
  generatePromptRequired: string;
  generatePlaceholder: string;
  generateModalTitle: string;
  generateResultTitle: string;
  generateResultDesc: string;

  summarizeTitle: string;
  summarizeFormatTitle: string;
  summarizeParagraph: string;
  summarizeParagraphDesc: string;
  summarizeBullets: string;
  summarizeBulletsDesc: string;
  summarizeResultTitle: string;
  summarizeResultBullets: string;
  summarizeResultParagraph: string;
  summarizePrefix: string;
  summarizeNoContent: string;

  synonymTitle: string;
  synonymNoResults: string;
  synonymClickToReplace: string;
  synonymWordRequired: string;

  btnApply: string;
  btnCancel: string;
  btnClose: string;
  btnGenerate: string;
  btnRegenerate: string;
  generating: string;
  loadingModel: string;
  preparing: string;
}

export const DEFAULT_LABELS: AiLabels = {
  featureRewrite: 'Reformulate',
  featureTranslate: 'Translate',
  featureGrammar: 'Correct grammar',
  featureGenerate: 'Generate content',
  featureSummarize: 'Summarize',
  featureToc: 'Generate TOC',
  featureSynonym: 'Find synonym',

  descRewrite: 'Rewrite selected text in a different style',
  descTranslate: 'Translate to another language',
  descGrammar: 'Fix spelling and grammar mistakes',
  descGenerate: 'Generate text with AI',
  descSummarize: 'Summarize the content',
  descToc: 'Create a table of contents',
  tocNoHeadings: 'No headings up to H{depth} found. Add headings or increase the TOC depth.',
  descSynonym: 'Find synonyms for the selected word',
  selectionRequired: 'Select text in the editor to use this feature.',

  panelTitle: 'AI Assistant',
  groupEdit: 'Edit',
  groupCreate: 'Create',
  groupAnalyze: 'Analyze',

  rewriteStyleTitle: 'Rewriting style',
  rewriteFormal: 'Formal',
  rewriteFormalDesc: 'Professional and academic tone',
  rewriteCasual: 'Casual',
  rewriteCasualDesc: 'Natural and relaxed tone',
  rewriteConcise: 'More concise',
  rewriteConciseDesc: 'Get straight to the point',
  rewriteExpanded: 'More detailed',
  rewriteExpandedDesc: 'Add details and nuances',
  rewriteStyleLabel: 'Style: {style}',

  translateTargetTitle: 'Target language',

  grammarDescription: 'Text corrected automatically',
  grammarNoContent: 'There is no text to check. Add content or select a passage.',
  grammarNoIssues: 'No grammar issues were found.',

  generateTitle: 'Generate content',
  generateDesc: 'Describe what you want to generate, then press Generate.',
  generatePromptRequired: 'Enter a prompt before generating content.',
  generatePlaceholder: 'Example: Write a paragraph about the benefits of remote work...',
  generateModalTitle: 'Generate content',
  generateResultTitle: 'Generated content',
  generateResultDesc: 'Generation result',

  summarizeTitle: 'Summary',
  summarizeFormatTitle: 'Summary format',
  summarizeParagraph: 'Paragraph',
  summarizeParagraphDesc: 'Written summary (selection or full document)',
  summarizeBullets: 'Key points',
  summarizeBulletsDesc: 'Main ideas (selection or full document)',
  summarizeResultTitle: 'Summary',
  summarizeResultBullets: 'Key points',
  summarizeResultParagraph: 'Paragraph summary',
  summarizePrefix: '\n\nSummary:\n',
  summarizeNoContent: 'No text to summarize. Add content or select a passage.',

  synonymTitle: 'Synonyms',
  synonymNoResults: 'No synonyms found',
  synonymClickToReplace: 'Click to replace',
  synonymWordRequired: 'Select a word to find synonyms.',

  btnApply: 'Apply',
  btnCancel: 'Cancel',
  btnClose: 'Close',
  btnGenerate: 'Generate',
  btnRegenerate: 'Regenerate',
  generating: 'Generating',
  loadingModel: 'Loading model...',
  preparing: 'Preparing...',
};

export const LOCALES: Record<UiLanguage, Partial<AiLabels>> = {
  en: {},
  fr: {
    featureRewrite: 'Reformuler',
    featureTranslate: 'Traduire',
    featureGrammar: 'Corriger la grammaire',
    featureGenerate: 'G\u00E9n\u00E9rer du contenu',
    featureSummarize: 'R\u00E9sumer',
    featureToc: 'G\u00E9n\u00E9rer le sommaire',
    featureSynonym: 'Trouver un synonyme',
    descRewrite: 'Changer le style du texte s\u00E9lectionn\u00E9',
    descTranslate: 'Traduire dans une autre langue',
    descGrammar: 'Corriger les fautes d\u2019orthographe',
    descGenerate: 'G\u00E9n\u00E9rer du texte par IA',
    descSummarize: 'R\u00E9sumer le contenu',
    descToc: 'Cr\u00E9er une table des mati\u00E8res',
    tocNoHeadings: 'Aucun titre jusqu\u2019\u00E0 H{depth} trouv\u00E9. Ajoutez des titres ou augmentez la profondeur du sommaire.',
    descSynonym: 'Trouver des synonymes du mot s\u00E9lectionn\u00E9',
    selectionRequired: 'S\u00E9lectionnez du texte dans l\u2019\u00E9diteur pour utiliser cette fonction.',
    rewriteStyleTitle: 'Style de r\u00E9\u00E9criture',
    rewriteFormal: 'Formel',
    rewriteFormalDesc: 'Ton professionnel et soutenu',
    rewriteCasual: 'D\u00E9contract\u00E9',
    rewriteCasualDesc: 'Ton naturel et d\u00E9tendu',
    rewriteConcise: 'Plus concis',
    rewriteConciseDesc: 'Aller droit au but',
    rewriteExpanded: 'Plus d\u00E9velopp\u00E9',
    rewriteExpandedDesc: 'Ajouter des d\u00E9tails et des nuances',
    rewriteStyleLabel: 'Style : {style}',
    translateTargetTitle: 'Langue de destination',
    grammarDescription: 'Texte corrig\u00E9 automatiquement',
    grammarNoContent: 'Aucun texte \u00E0 v\u00E9rifier. Ajoutez du contenu ou s\u00E9lectionnez un passage.',
    grammarNoIssues: 'Aucune faute de grammaire d\u00E9tect\u00E9e.',
    generateTitle: 'G\u00E9n\u00E9rer du contenu',
    generateDesc: 'D\u00E9crivez ce que vous voulez g\u00E9n\u00E9rer, puis appuyez sur G\u00E9n\u00E9rer.',
    generatePromptRequired: 'Saisissez une consigne avant de g\u00E9n\u00E9rer du contenu.',
    generatePlaceholder: 'Exemple : \u00C9cris un paragraphe sur les avantages du t\u00E9l\u00E9travail...',
    generateModalTitle: 'G\u00E9n\u00E9rer du contenu',
    generateResultTitle: 'Contenu g\u00E9n\u00E9r\u00E9',
    generateResultDesc: 'R\u00E9sultat de la g\u00E9n\u00E9ration',
    summarizeTitle: 'R\u00E9sum\u00E9',
    summarizeFormatTitle: 'Format du r\u00E9sum\u00E9',
    summarizeParagraph: 'Paragraphe',
    summarizeParagraphDesc: 'R\u00E9sum\u00E9 r\u00E9dig\u00E9 (s\u00E9lection ou document entier)',
    summarizeBullets: 'Points cl\u00E9s',
    summarizeBulletsDesc: 'Id\u00E9es principales (s\u00E9lection ou document entier)',
    summarizeResultTitle: 'R\u00E9sum\u00E9',
    summarizeResultBullets: 'Points cl\u00E9s',
    summarizeResultParagraph: 'R\u00E9sum\u00E9 en paragraphe',
    summarizePrefix: '\n\nR\u00E9sum\u00E9 :\n',
    summarizeNoContent: 'Aucun texte \u00E0 r\u00E9sumer. Ajoutez du contenu ou s\u00E9lectionnez un passage.',
    synonymTitle: 'Synonymes',
    synonymNoResults: 'Aucun synonyme trouv\u00E9',
    synonymClickToReplace: 'Cliquer pour remplacer',
    synonymWordRequired: 'S\u00E9lectionnez un mot pour trouver des synonymes.',
    panelTitle: 'Assistant IA',
    groupEdit: '\u00C9dition',
    groupCreate: 'Cr\u00E9er',
    groupAnalyze: 'Analyser',
    btnApply: 'Appliquer',
    btnCancel: 'Annuler',
    btnClose: 'Fermer',
    btnGenerate: 'G\u00E9n\u00E9rer',
    btnRegenerate: 'R\u00E9g\u00E9n\u00E9rer',
    generating: 'G\u00E9n\u00E9ration',
    loadingModel: 'Chargement du mod\u00E8le...',
    preparing: 'Pr\u00E9paration...',
  },
  de: {
    featureRewrite: 'Umformulieren',
    featureTranslate: '\u00DCbersetzen',
    featureGrammar: 'Grammatik korrigieren',
    featureGenerate: 'Inhalt generieren',
    featureSummarize: 'Zusammenfassen',
    featureToc: 'Inhaltsverzeichnis erstellen',
    featureSynonym: 'Synonym finden',
    descRewrite: 'Ausgew\u00E4hlten Text in einem anderen Stil umformulieren',
    descTranslate: 'In eine andere Sprache \u00FCbersetzen',
    descGrammar: 'Rechtschreib- und Grammatikfehler korrigieren',
    descGenerate: 'Text mit KI generieren',
    descSummarize: 'Den Inhalt zusammenfassen',
    descToc: 'Inhaltsverzeichnis erstellen',
    tocNoHeadings: 'Keine \u00DCberschriften bis H{depth} gefunden. F\u00FCgen Sie \u00DCberschriften hinzu oder erh\u00F6hen Sie die Tiefe des Inhaltsverzeichnisses.',
    descSynonym: 'Synonyme f\u00FCr das ausgew\u00E4hlte Wort finden',
    selectionRequired: 'W\u00E4hlen Sie Text im Editor aus, um diese Funktion zu verwenden.',
    rewriteStyleTitle: 'Umformulierungsstil',
    rewriteFormal: 'Formell',
    rewriteFormalDesc: 'Professioneller und akademischer Ton',
    rewriteCasual: 'Locker',
    rewriteCasualDesc: 'Nat\u00FCrlicher und entspannter Ton',
    rewriteConcise: 'Kompakter',
    rewriteConciseDesc: 'Direkt auf den Punkt kommen',
    rewriteExpanded: 'Ausf\u00FChrlicher',
    rewriteExpandedDesc: 'Details und Nuancen hinzuf\u00FCgen',
    rewriteStyleLabel: 'Stil: {style}',
    translateTargetTitle: 'Zielsprache',
    grammarDescription: 'Text automatisch korrigiert',
    grammarNoContent: 'Kein Text zum Pr\u00FCfen. F\u00FCgen Sie Inhalt hinzu oder w\u00E4hlen Sie einen Abschnitt aus.',
    grammarNoIssues: 'Es wurden keine Grammatikfehler gefunden.',
    generateTitle: 'Inhalt generieren',
    generateDesc: 'Beschreiben Sie, was Sie generieren m\u00F6chten, und dr\u00FCcken Sie dann Generieren.',
    generatePromptRequired: 'Geben Sie vor der Generierung einen Prompt ein.',
    generatePlaceholder: 'Beispiel: Schreiben Sie einen Absatz \u00FCber die Vorteile des Remote-Arbeitens...',
    generateModalTitle: 'Inhalt generieren',
    generateResultTitle: 'Generierter Inhalt',
    generateResultDesc: 'Generierungsergebnis',
    summarizeTitle: 'Zusammenfassung',
    summarizeFormatTitle: 'Zusammenfassungsformat',
    summarizeParagraph: 'Absatz',
    summarizeParagraphDesc: 'Schriftliche Zusammenfassung (Auswahl oder gesamtes Dokument)',
    summarizeBullets: 'Hauptpunkte',
    summarizeBulletsDesc: 'Wichtigste Ideen (Auswahl oder gesamtes Dokument)',
    summarizeResultTitle: 'Zusammenfassung',
    summarizeResultBullets: 'Hauptpunkte',
    summarizeResultParagraph: 'Absatz-Zusammenfassung',
    summarizePrefix: '\n\nZusammenfassung:\n',
    summarizeNoContent: 'Kein Text zum Zusammenfassen. F\u00FCgen Sie Inhalt hinzu oder w\u00E4hlen Sie einen Abschnitt aus.',
    synonymTitle: 'Synonyme',
    synonymNoResults: 'Keine Synonyme gefunden',
    synonymClickToReplace: 'Zum Ersetzen klicken',
    synonymWordRequired: 'W\u00E4hlen Sie ein Wort aus, um Synonyme zu finden.',
    panelTitle: 'KI-Assistent',
    groupEdit: 'Bearbeiten',
    groupCreate: 'Erstellen',
    groupAnalyze: 'Analysieren',
    btnApply: 'Anwenden',
    btnCancel: 'Abbrechen',
    btnClose: 'Schlie\u00DFen',
    btnGenerate: 'Generieren',
    btnRegenerate: 'Neu generieren',
    generating: 'Generierung',
    loadingModel: 'Modell wird geladen...',
    preparing: 'Vorbereitung...',
  },
  es: {
    featureRewrite: 'Reformular',
    featureTranslate: 'Traducir',
    featureGrammar: 'Corregir gram\u00E1tica',
    featureGenerate: 'Generar contenido',
    featureSummarize: 'Resumir',
    featureToc: 'Generar \u00EDndice',
    featureSynonym: 'Buscar sin\u00F3nimo',
    descRewrite: 'Reformular el texto seleccionado en un estilo diferente',
    descTranslate: 'Traducir a otro idioma',
    descGrammar: 'Corregir errores ortogr\u00E1ficos y gramaticales',
    descGenerate: 'Generar texto con IA',
    descSummarize: 'Resumir el contenido',
    descToc: 'Crear una tabla de contenidos',
    tocNoHeadings: 'No se encontraron encabezados hasta H{depth}. A\u00F1ade encabezados o aumenta la profundidad del \u00EDndice.',
    descSynonym: 'Buscar sin\u00F3nimos de la palabra seleccionada',
    selectionRequired: 'Selecciona texto en el editor para usar esta funci\u00F3n.',
    rewriteStyleTitle: 'Estilo de reescritura',
    rewriteFormal: 'Formal',
    rewriteFormalDesc: 'Tono profesional y acad\u00E9mico',
    rewriteCasual: 'Informal',
    rewriteCasualDesc: 'Tono natural y relajado',
    rewriteConcise: 'M\u00E1s conciso',
    rewriteConciseDesc: 'Ir directo al grano',
    rewriteExpanded: 'M\u00E1s detallado',
    rewriteExpandedDesc: 'A\u00F1adir detalles y matices',
    rewriteStyleLabel: 'Estilo: {style}',
    translateTargetTitle: 'Idioma de destino',
    grammarDescription: 'Texto corregido autom\u00E1ticamente',
    grammarNoContent: 'No hay texto que revisar. A\u00F1ade contenido o selecciona un fragmento.',
    grammarNoIssues: 'No se encontraron errores gramaticales.',
    generateTitle: 'Generar contenido',
    generateDesc: 'Describe lo que quieres generar, luego presiona Generar.',
    generatePromptRequired: 'Escribe una instrucci\u00F3n antes de generar contenido.',
    generatePlaceholder: 'Ejemplo: Escribe un p\u00E1rrafo sobre las ventajas del teletrabajo...',
    generateModalTitle: 'Generar contenido',
    generateResultTitle: 'Contenido generado',
    generateResultDesc: 'Resultado de la generaci\u00F3n',
    summarizeTitle: 'Resumen',
    summarizeFormatTitle: 'Formato del resumen',
    summarizeParagraph: 'P\u00E1rrafo',
    summarizeParagraphDesc: 'Resumen escrito (selecci\u00F3n o documento completo)',
    summarizeBullets: 'Puntos clave',
    summarizeBulletsDesc: 'Ideas principales (selecci\u00F3n o documento completo)',
    summarizeResultTitle: 'Resumen',
    summarizeResultBullets: 'Puntos clave',
    summarizeResultParagraph: 'Resumen en p\u00E1rrafo',
    summarizePrefix: '\n\nResumen:\n',
    summarizeNoContent: 'No hay texto que resumir. A\u00F1ade contenido o selecciona un fragmento.',
    synonymTitle: 'Sin\u00F3nimos',
    synonymNoResults: 'No se encontraron sin\u00F3nimos',
    synonymClickToReplace: 'Haz clic para reemplazar',
    synonymWordRequired: 'Selecciona una palabra para buscar sin\u00F3nimos.',
    panelTitle: 'Asistente IA',
    groupEdit: 'Editar',
    groupCreate: 'Crear',
    groupAnalyze: 'Analizar',
    btnApply: 'Aplicar',
    btnCancel: 'Cancelar',
    btnClose: 'Cerrar',
    btnGenerate: 'Generar',
    btnRegenerate: 'Regenerar',
    generating: 'Generando',
    loadingModel: 'Cargando modelo...',
    preparing: 'Preparando...',
  },
};

export interface AiOptions {
  provider?: AiProviderType;
  features?: Partial<Record<AiFeature, boolean | Record<string, unknown>>>;
  model?: string;
  debug?: boolean;
  temperature?: number;
  /** Backend proxy URL for the `api` provider (base path included by PHP). */
  endpoint?: string;
  ui_language?: UiLanguage;
  labels?: Partial<AiLabels>;
  translate?: {
    target_languages?: string[];
    default_language?: string;
  };
  toc?: {
    depth?: number;
  };
  synonym?: {
    count?: number;
  };
}

export interface AiProgressEvent {
  feature: AiFeature;
  status: 'loading' | 'ready' | 'error';
  progress: number;
  message?: string;
}

export interface AiProvider {
  readonly name: string;
  readonly requiresApiKey: boolean;
  readonly supportedFeatures: AiFeature[];

  isAvailable(): boolean;
  rewrite(text: string, style: RewriteStyle): Promise<string>;
  translate(text: string, targetLang: string): Promise<string>;
  correct(text: string): Promise<GrammarSuggestion[]>;
  generate(prompt: string, onStream?: (chunk: string) => void): Promise<string>;
  summarize(text: string, format: SummaryFormat): Promise<string>;
  findSynonyms(word: string, count: number): Promise<SynonymResult[]>;
}

export interface AiFeatureInterface {
  readonly name: AiFeature;
  readonly label: string;
  readonly requiresSelection: boolean;

  trigger(anchorRect?: DOMRect): Promise<void>;
}
