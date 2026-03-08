# Design System Visuel : KTK Designed

Ceci est la référence de design obligatoire. Ne générez **JAMAIS** de code, utilisez uniquement ces directives comme référence de style.

## Thème Global
- **Ambiance :** Futuriste, Cyberpunk, High-Tech, Brut
- **Style Visuel :** Sombre, contraste élevé, néons (bleu/cyan), éléments de verre (glassmorphism)

## Palettes de Couleurs
- Fond principal : `#070C14` (Très sombre, presque noir)
- Fond secondaire : `#0D1526` (Bleu nuit profond)
- Accent Principal (Néon) : `#3B82F6` (Bleu vibrant)
- Accent Secondaire (Néon) : `#06B6D4` (Cyan brillant)
- Texte principal : `#FFFFFF` (Blanc pur)
- Texte secondaire : `rgba(255, 255, 255, 0.55)` (Blanc transparent)
- Bordures/Glass : `rgba(59, 130, 246, 0.2)`

## Typographie
- **Titres Principaux (H1, H2) :** `Bebas Neue` (Majuscules, impactant)
- **Titres de Section :** `Space Grotesk`
- **Texte courant :** `Inter`
- **Métadonnées / Boutons :** `JetBrains Mono`

## Pièges d'Intégration connus (GSAP)
- **Positionnement Absolu & GSAP :** Lorsque vous utilisez GSAP pour animer un conteneur (ex: `scrollTrigger` avec un `yPercent` sur un div conteneur), tous les enfants en `position: absolute` à l'intérieur de ce conteneur se déplaceront avec lui. Si vous souhaitez ancrer des éléments de façon absolue par rapport à l'écran entier (comme des indicateurs de scroll ou des meta-données en bas de l'écran), ils **doivent être placés en dehors** du conteneur animé par GSAP.

## Éléments d'Interface (Glassmorphism)
- Les cartes et conteneurs doivent avoir un fond semi-transparent (ex: `rgba(13, 21, 38, 0.6)`), un flou d'arrière-plan, et de fines bordures bleutées.
- Les boutons ont des bordures nettes avec des effets de lueur au survol.
- L'utilisation de majuscules est très fréquente pour les petits labels ou les boutons.
