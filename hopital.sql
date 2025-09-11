-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : jeu. 11 sep. 2025 à 17:35
-- Version du serveur : 10.3.39-MariaDB-0+deb10u1
-- Version de PHP : 8.2.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `hopital`
--

-- --------------------------------------------------------

--
-- Structure de la table `genre`
--

CREATE TABLE `genre` (
  `libelle` varchar(15) NOT NULL,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `genre`
--

INSERT INTO `genre` (`libelle`, `id`) VALUES
('Roman', 1),
('Manga', 2),
('Documentaire', 3),
('Science-Fiction', 4),
('Bande dessinée', 5);

-- --------------------------------------------------------

--
-- Structure de la table `livre`
--

CREATE TABLE `livre` (
  `cote` varchar(11) NOT NULL,
  `titre` text NOT NULL,
  `auteur` text NOT NULL,
  `dateSortie` date NOT NULL,
  `resume` text NOT NULL,
  `genre` int(11) NOT NULL,
  `couverture` varchar(100) NOT NULL,
  `ISBN` bigint(13) NOT NULL,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `livre`
--

INSERT INTO `livre` (`cote`, `titre`, `auteur`, `dateSortie`, `resume`, `genre`, `couverture`, `ISBN`, `id`) VALUES
('RALB', 'L\'étranger ', 'Albert Camus ', '1942-05-19', 'Publié en 1942, l\'Étranger retrace l\'histoire d\'un homme ordinaire soumis à l\'absurdité de l\'existence et de la condition. Rédigé au passé, ce récit propose de suivre le parcours de Meursault, de l\'annonce du décès de sa mère jusqu\'à sa condamnation pour homicide, un an plus tard. ', 1, 'img/roman/letranger.jpg', 9780042889429, 1),
('MHAJ', 'Attaque des titans', 'Hajime Isayama', '0209-02-19', 'L’histoire suit Eren Yeager, un jeune garçon qui rêve de voir le monde extérieur, au-delà des murs protecteurs. Après l\'apparition soudaine d’un Titan colossal qui détruit une partie du mur, sa ville est envahie, et sa mère est tuée par un Titan. Eren, avec ses amis Mikasa Ackerman et Armin Arlert, rejoint l’armée pour se venger des Titans et découvrir la vérité sur leur origine.Au fur et à mesure que l’histoire progresse, des secrets et des complots sont révélés sur les Titans, les murs, et le passé mystérieux de l’humanité. ', 2, 'img/manga/attaque.jpg', 9780053479387, 2),
('RHOL', 'Meutre mode d\'emploi', 'Holly Jackson', '2019-05-09', ' Sal Righ s\'est suicidé après avoir été accusé du meurtre de sa petite amie, Andie Bell. Cinq ans plus tard, Pippa ne croit toujours pas à sa culpabilité. Elle décide de rouvrir elle-même l\'enquête et découvre qu\'Andie vendait de la drogue et harcelait ses camarades tout en maintenant une façade de jeune fille modèle. Elle ne tarde pas à recevoir des menaces de mort du véritable meurtrier.', 1, 'img/roman/meurtre.jpg', 9780072128987, 3),
('RALE', 'Le Comte de Monte-Cristo ', 'Alexandre Dumas ', '1846-01-15', 'C\'est l\'histoire d\'Edmond Dantès, jeune capitaine au long cours, jeté par un infâme complot dans les geôles du château d\'If, et qui par la grâce d\'un trésor mystérieux saura faire justice. C\'est une histoire de pouvoir et d\'argent qui nous entraîne de Marseille à l\'île de Monte-Cristo, puis de Rome au Paris des années 1830, où règnent banquiers et gens d\'affaires. C\'est l\'histoire d\'une vengeance implacable née sur les ruines d\'un amour brisé, une histoire fabuleuse, généreuse et irrésistible, qui conquiert tous les publics depuis cent cinquante ans. ', 1, 'img/roman/montecristo.jpg', 9780096077292, 4),
('RR.F', 'Babel', 'R.F. Kuang', '2022-08-08', 'L\'intrigue se concentre autour de Robin Swift un orphelin de Chine, éduqué par son maître pour devenir traducteur du Mandarin à l\'Anglais à Babel. L\'inscription de Swift a lieu en même temps que trois autres nouveaux élèves de l\'Institut, Ramy, Victoire et Letti, qui rapidement deviendront amis. L\'intrigue suit ces jeunes universitaires et comment ils en viennent peu à peu à comprendre que leurs efforts académiques aident à maintenir en place la suprématie impérialiste britannique. Avec l\'aide d\'un mouvement de résistance surnommé la Société d\'Hermes, le groupe d\'amis vont débattre à propos des moyens pour empêcher une guerre de l\'opium et l\'utilisation de la violence.', 1, 'img/roman/babel.jpg', 9780137218464, 5),
('DVIR', 'Mode - De la haute couture à la rue', 'Virginie Aladjidi', '2023-05-10', 'La mode change à chaque saison. Et pourtant, dans nos armoires, on aime retrouver ces vêtements qu\'on appelle aujourd\'hui les basiques : le sweat, la petite robe noire, le jean, une paire de baskets... L\'exploration de ces pièces iconiques nous révèle les dessous de la mode et son histoire, à travers les époques. De la robe à panier au sweat à capuche, en passant par le costume pour les femmes, les modes se sont succédées et témoignent des évolutions de la société. De la reine Marie-Antoinette, véritable \"influenceuse\" de son époque, en passant par l\'impératrice Eugénie, des premiers grands magasins aux premières grandes marques de haute couture, les tendances vestimentaires sont révélatrices de la place des femmes et des hommes dans la société : on court mieux en pantalon qu\'avec une robe à panier ou une jupe crayon ! Une liberté nouvelle a émergé au sens propre, pour les femmes en particulier, qui peuvent avancer dans la vie sans être entravées... Mais la dépendance à la dernière mode, aux marques, à l\'exhibition de la richesse, peut aussi limiter notre liberté intérieure ! La mode d\'aujourd\'hui joue chaque saison avec des basiques relookés : on trouve souvent ces pièces dans les armoires : un jean, une robe, un costume, une jupe, un t-shirt, des baskets, un sweat, un trench, peut-être un sac, un foulard et des sous-vêtements ! Ce livre passionnant est un inventaire des petites et grandes histoires qui ont entouré la vie de ces basiques. ', 3, 'img/docu/mode.jpg', 9780185702843, 6),
('BHER', 'Les 7 Boules de cristal', 'Hergé', '2021-09-20', 'Dans Les 7 Boules de cristal (1948), sept savants sont mystérieusement frappés de léthargie à leur retour d\'une expédition dans les Andes. Le professeur Tournesol ayant disparu, Tintin et le Capitaine partent à sa recherche. Créé en 1929 par un certain Georges Remi, qui signait d\'ores et déjà ses dessins du nom d\'Hergé, Tintin connaîtra vingt-trois aventures dont, jusqu\'à présent, le succès auprès des jeunes de 7 à 77 ans ne s\'est jamais démenti.', 5, 'img/bd/cristal.jpg\r\n', 9780234899787, 7),
('MMAS', 'Naruto Shipuden ', 'Masashi Kishimoto', '2007-02-15', 'Naruto Uzumaki, un jeune ninja qui rêve de devenir le Hokage, le leader de son village, pour être reconnu et respecté. Orphelin et rejeté à cause du démon à neuf queues scellé en lui, Naruto surmonte ses difficultés avec détermination. Au fil de l\'histoire, il forme des liens d\'amitié avec ses compagnons de mission, Sasuke et Sakura, tout en affrontant des ennemis puissants et en cherchant à comprendre sa propre identité. Le manga aborde des thèmes tels que l\'amitié, la persévérance et la recherche de soi. ', 2, 'img/manga/naruto.jpg', 9780257807287, 8),
('MKOY', 'Demon Slayer ', 'Koyoharu Gotōge', '2016-10-21', 'Tanjiro Kamado, un jeune garçon dont la famille est tuée par des démons, et dont la sœur Nezuko est transformée en démon. Pour la sauver et venger sa famille, Tanjiro devient un démon slayer et combat des démons aux côtés de ses compagnons. Le manga est célèbre pour ses combats intenses, ses personnages touchants et son animation spectaculaire. ', 2, 'img/manga/demonslayer.jpg\r\n', 9780264375814, 9),
('RSUZ', 'Hunger Games ', 'Suzanne Collins ', '2008-09-14', 'Les Hunger Games ont commencé. Le vainqueur deviendra riche et célèbre. Les autres mourront... Dans un futur sombre, sur les ruines des États-Unis, un jeu télévisé est créé pour contrôler le peuple par la terreur. Douze garçons et douze filles tirés au sort participent à cette sinistre téléréalité, que tout le monde est forcé de regarder en direct. Une seule règle dans l\'arène : survivre, à tout prix. Quand sa petite sœur est appelée pour participer aux Hunger Games, Katniss n\'hésite pas une seconde. Elle prend sa place, consciente du danger. À seize ans, Katniss a déjà été confrontée plusieurs fois à la mort. Chez elle, survivre est comme une seconde nature...', 1, 'img/roman/hungergames.jpg', 9780273929113, 10),
('BYUM', 'Heidi', 'Yumiko Igarashi/Glénat', '2010-03-24', 'Heidi est une jeune orpheline qui vit avec son grand-père dans les montagnes suisses. Elle découvre la beauté de la nature et se fait de nouveaux amis dans les alpages. Cependant, sa vie change lorsqu\'elle est envoyée en ville pour tenir compagnie à une jeune fille malade, Clara. Heidi doit alors s\'adapter à ce nouvel environnement urbain tout en gardant l\'espoir de retourner un jour auprès de son grand-père et de ses amis des montagnes.', 5, 'img/bd/heidi.jpeg', 9780284233255, 11),
('DCAR', 'L\'axolotl, les secrets d\'une métamorphose\r\n', 'Caroline Pellissier, Virginie Aladjidi', '2023-03-22', 'Difficile de définir l\'axolotl, ce petit animal qui vit dans certains lacs froids des hauts plateaux près de la ville de Mexico. Cette espèce endémique est un amphibien, une sorte de salamandre, qui reste néanmoins toute sa vie sous forme de têtard, ne devenant jamais \"adulte\", mais pouvant quand même se reproduire. Et pourtant, si l\'eau dans laquelle il vit passe au-dessus de 22 degrés, l\'axolotl se métamorphose ! Il perd ses branchies, change de peau, gagne la terre et perd la capacité de nager. Cette drôle de bestiole intéresse la science pour sa capacité à se régénérer. On l\'étudie notamment dans la recherche contre le cancer ou l\'infertilité féminine. L\'axolotl est loin d\'avoir livré tous ses secrets ! ', 3, 'img/docu/axolotl.jpg', 9780286334045, 12),
('RDAN', 'Anatomy', 'Dana Schwartz', '2025-04-02', 'zdbhzfdhzend', 1, 'img/roman/anatomy.jpeg', 9780296641296, 13),
('RANT', 'Le Petit Prince ', 'Antoine de Saint-Exupéry', '1943-04-06', 'Le Petit Prince vient d’une planète à peine plus grande que lui sur laquelle il y a des baobabs et une fleur très précieuse, qui fait sa coquette et dont il se sent responsable. Le Petit Prince aime le coucher de soleil. Un jour, il l\'a vu quarante-quatre fois ! Il a aussi visité d\'autres planètes et rencontré des gens très importants qui ne savaient pas répondre à ses questions. Sur la Terre, il a apprivoisé le renard, qui est devenu son ami. Et il a rencontré l’aviateur échoué en plein désert du Sahara. Alors, il lui a demandé : « S’il vous plaît… dessine-moi un mouton ! »', 1, 'img/roman/petitprince.jpg', 9780351718204, 14),
('MKAI', 'My promised neverland', 'Kaiu Shirai-Posuka Demizu', '2016-02-12', 'Emma, Norman et Ray, trois enfants d’un orphelinat, qui découvrent que les enfants sont en réalité élevés pour être mangés par des démons. Ils décident de fuir et de sauver les autres enfants, tout en affrontant de nombreux dangers et en découvrant des secrets sur leur monde. Le manga est connu pour ses intrigues tendues, ses mystères et ses retournements de situation. ', 2, 'img/manga/my.jpg', 9780354690605, 15),
('RCHA', 'Jane Eyre', 'Charlotte Brontë', '1847-10-19', 'Orpheline, Jane Eyre est recueillie à contrecœur par une tante qui la traite durement et dont les enfants rudoient leur cousine. Placée ensuite en pension, elle y reste jusqu\'à l\'âge de dix-huit ans. Elle devient alors gouvernante pour le noble M. Rochester, dont elle tombe bientôt amoureuse, mais les obstacles seront nombreux. Jane Eyre, c\'est Charlotte Brontë elle-même, dont l\'oeuvre, unique dans la production féminine de son époque, bouleverse encore, après plus d\'un siècle, les lecteurs du monde entier. Ce roman autobiographique est aussi son chef-d\'oeuvre. Avec une vérité, une intensité d\'expression jamais égalée peut-être, elle y retrace la vie d\'une pauvre gouvernante aimée du père de son élève, le rude Rochester, dont l\'existence s\'entoure de tragique et de mystère.', 1, 'img/roman/charlottebronte.jpeg', 9780470359175, 16),
('RMIG', 'Don Quichotte', 'Miguel de Cervantes', '1605-03-11', 'L’intrigue couvre les aventures d\'un pauvre hidalgo (gentilhomme) de la Manche, dénommé Alonso Quichano, et obsédé par les livres de chevalerie, qu\'il collectionne dans sa bibliothèque de façon maladive. Ceux-ci troublent son jugement au point que Quichano se prend un beau jour pour le chevalier errant Don Quichotte, dont la mission est de parcourir l’Espagne pour combattre le mal et protéger les opprimés. Il prend la route, monté sur son vieux cheval Rossinante, et prend pour écuyer un naïf paysan, Sancho Panza, qui chevauche un âne (Rucio dans le texte espagnol, Grison dans la version française). Don Quichotte voit dans la moindre auberge un château enchanté, prend les filles de paysans pour de belles princesses et les moulins à vent pour des géants envoyés par de méchants magiciens. Il fait d’une paysanne de son pays, Dulcinée du Toboso, qu’il ne rencontrera jamais, la dame de ses pensées à qui il jure amour et fidélité. Sancho Panza, dont la principale préoccupation est, comme son nom l’indique, de se remplir la panse, estime que son maître souffre de visions, mais se conforme à sa conception du monde, et entreprend avec lui de briser l’envoûtement dont est victime Dulcinée.', 1, 'img/roman/donquichotte.jpeg', 9780470721079, 17),
('MTIT', 'Bleach', 'Tite Kubo', '2001-02-04', ' Ichigo Kurosaki, un adolescent qui obtient des pouvoirs de Shinigami après avoir accidentellement absorbé ceux de Rukia Kuchiki, une Shinigami. Il devient un protecteur des humains contre les Hollows (esprits malveillants) et aide à guider les âmes des défunts. Ichigo rejoint la Soul Society pour défendre le monde spirituel et affronte divers ennemis, comme des Shinigami déchus et des créatures puissantes telles que les Espadas et les Quincys. Le manga est connu pour ses combats intenses et son univers riche en mystères et en personnages divers. ', 2, 'img/manga/bleach.jpg', 9780495909025, 18),
('MHIR', 'FairyTail', 'Hiro Mashima', '2006-08-02', 'Natsu Dragnir, un mage de feu membre de la guilde magique Fairy Tail, et ses compagnons, dont Lucy, Gray, et Erza, qui accomplissent des missions tout en affrontant des ennemis puissants. La série met en avant l’amitié, la camaraderie et les batailles épiques, avec des aventures remplies de magie et de courage. ', 2, 'img/manga/fairy.jpg', 9780503025747, 19),
('DFLE', 'Abysses : exploration d\'un nouveau monde', 'Fleur Daugey', '2024-09-04', 'Une exploration d\'une beauté inouïe dans le fond des fonds marins, où l\'obscurité est totale, où les humains ne s\'aventurent que rarement, et où l\'on peut croiser des créatures vivantes extraordinaires. Ce documentaire nous fait en effet découvrir des espèces inconnues, dont les modes de vie peuvent inspirer les humains pour arriver à descendre toujours plus en profondeur. Quel défi ! ', 3, 'img/docu/abysses.jpg', 9780548249989, 20),
('MGEG', 'Jujutsu kaisen', 'Gege Akutami', '2018-02-12', 'Yuji Itadori, un adolescent qui avale un doigt maudit, appartenant au démon Ryomen Sukuna, et se retrouve plongé dans le monde des malédictions. Il rejoint l\'école de sorcellerie Jujutsu Tech, où il apprend à combattre les malédictions aux côtés de ses camarades Megumi et Nobara, et de leur puissant professeur Satoru Gojo. Le manga est connu pour ses combats intenses, ses personnages intéressants et ses thèmes sur la vie, la mort et le sacrifice. ', 2, 'img/manga/jujutsu.jpg', 9780588123740, 21),
('BJAN', 'Le Petit Spirou Tome 20 : Y a pas de mais !', 'Janry', '2010-03-24', 'Le Petit Spirou, c\'est avant tout une galerie de personnages incroyables : de la grand-mamy en mal d\'affection et souffrant d\'Alzheimer au point de ne plus se souvenir de son propre petit-fils jusqu\'à M. Mégot, le professeur de gym adepte du moindre effort et fan de fake news, en passant par Suzette, petite amie officielle du Petit Spirou, qui a décidé de devenir végane et star des réseaux sociaux en même temps : tous les personnages de la série sont inoubliables ! Ce tome 20 ne fait pas exception à la règle en passant sans transition du rire à l\'émotion. Une totale réussite ! ', 5, 'img/bd/spirou.jpg', 9780597786517, 22),
('DANT', 'Chiens et chats, sous la loupe des scientifiques', 'Antonio Fischetti', '2015-04-01', 'Chiens et chats sont les animaux de compagnie préférés des humains. Pourtant, même s\'ils nous sont proches, nous avons parfois du mal à décoder leur comportement. Que signifient les aboiements d\'un chien ? Et pourquoi remue-t-il la queue à gauche plutôt qu\'à droite ? À quoi servent les moustaches d\'un chat ? Que signifient les ronronnements du chat ? Des vétérinaires et des scientifiques tentent de répondre à ces questions. Non sans humour, cet album documentaire illustré nous fait entrer dans l\'univers de nos compagnons à poils ! ', 3, 'img/docu/chienschats.jpg', 9780627806756, 23),
('MEII', 'One piece', 'Eiichiro Oda', '1997-03-02', 'Monkey D. Luffy, un jeune pirate dont le rêve est de devenir le \"Roi des Pirates\" en trouvant le trésor légendaire appelé One Piece. Avec son équipage, les Chapeaux de Paille, Luffy voyage à travers la Grand Line, affrontant des ennemis puissants, découvrant des secrets et poursuivant les rêves personnels de chaque membre. Le manga combine action, humour et émotions, tout en abordant des thèmes comme l\'amitié, la liberté et la poursuite de ses rêves. ', 2, 'img/manga/onepiece.jpg', 9780629046448, 24),
('MYAS', 'Kingdom ', 'Yasuhisa Hara', '2006-01-26', 'Shin, un jeune soldat de l\'ancienne Chine, qui rêve de devenir un grand général et de contribuer à l\'unification du pays. Il rejoint l\'armée du royaume de Qin, se lie avec le roi Ei Sei et participe à d\'innombrables batailles pour réaliser cet objectif. Le manga est connu pour ses batailles épiques, ses stratégies militaires et ses personnages profonds. ', 2, 'img/manga/kingdom.jpg', 9780706123294, 25),
('SPIE', 'La planète des singes ', 'Pierre Boulle ', '1963-03-21', 'Ulysse Mérou, un astronaute, s\'écrase avec son vaisseau sur une planète lointaine où les singes dominent une civilisation avancée. Les humains, considérés comme des animaux sauvages, sont sous la domination des singes, qui sont divisés en différentes castes (chimpanzés, gorilles, orangs-outans). Ulysse doit naviguer dans cette société inversée, chercher à comprendre les singes et trouver un moyen de retourner sur Terre. Le roman explore des thèmes sur l\'évolution, la domination et la condition humaine. C\'est plus concis, j\'espère ', 4, 'img/sf/planetesinges.jpg', 9780748200909, 26),
('DSIM', 'La grande histoire des explorations', 'Simon Théophile', '2019-11-06', 'Une petite encyclopédie de l\'exploration qui appelle au voyage et à la découverte. «La Grande Histoire des explorations» retrace l\'histoire de la découverte des mondes inconnus : celle des continents, celle des océans, celle des pôles, celle du ciel et de l\'espace, celle des fonds marins. À travers une approche chronologique et thématique, ce sont plus de 100 entrées enrichies d\'images qui invitent plus encore à l\'évasion ; ce livre nous montre à quel point les intrépides aventuriers et aventurières du passé - et ceux et celles du présent - contribuent à la recherche scientifique, aux échanges commerciaux et à l\'élargissement de l\'horizon des peuples. ', 3, 'img/docu/explorations.jpg', 9780766489267, 27),
('DRAP', 'Petites et grandes histoires du rock', 'Raphaële Botte, Arno Dufour', '2019-10-02', 'D\'Elvis aux Beach boys, des Beatles à Nirvana, un panorama décoiffant de la culture rock, où l\'on évoque aussi les codes vestimentaires liés à chaque univers musical, où l\'on découvre les parcours de personnages excentriques, tourmentés et talentueux, leurs errances, leurs excès et leurs concerts mémorables. Pour chaque groupe ou artiste, une play-list des \"indispensables\" complète le portrait. ', 3, 'img/docu/rock.jpg', 9780882247840, 28),
('SH.G', 'La guerre des monde', 'H.G. Wells', '1898-02-02', 'Des cylindres martiens s’écrasent sur Terre, libérant des extraterrestres technologiquement avancés. Ces envahisseurs, avec leurs machines de guerre, dévastent l’humanité. Le narrateur raconte sa lutte pour survivre au milieu du chaos, alors que la civilisation humaine s’effondre face à l\'invasion. Mais finalement, les Martiens succombent aux maladies terrestres, mettant fin à leur domination. ', 4, 'img/sf/guerredesmondes.jpg', 9780929748991, 29),
('SVER', 'Divergente', 'Veronica Roth', '2011-04-26', 'ans un futur où la société est divisée en cinq factions, Tris Prior, une jeune fille de 16 ans, découvre qu\'elle est \"Divergente\" et ne correspond à aucune faction spécifique. Elle choisit de rejoindre les Dauntless, où elle doit subir un entraînement intense. En découvrant une conspiration menaçant la société, Tris lutte pour sa survie tout en naviguant entre son identité et son rôle dans la résistance. ', 4, 'img/sf/divergent.jpg', 9780951757606, 30),
('RZOU', 'Tant que fleuriront les citronniers ', 'Zoulfa Katouh', '2022-09-13', 'Tant que les citronniers fleuriront, il y aura de l\'espoir... Salama Kassab, 18 ans, avait la vie devant elle, quand la révolution a commencé en Syrie et quand les combats lui ont tout pris : sa famille, son avenir de pharmacienne. Il ne lui reste plus que Layla, sa belle-sœur enceinte, et sa conviction de pouvoir aider son pays grâce à son travail bénévole à l\'hôpital. Mais elle est tiraillée entre l\'envie de se rendre utile, et celle de mettre Layla à l\'abri. Au moment où elle se résigne finalement à fuir la Syrie, une rencontre avec un jeune militant plein d\'espoir va tout remettre en cause.', 1, 'img/roman/citronniers.jpg', 9780957990206, 31),
('SFRA', 'Dune', 'Frank Herber', '1965-02-12', 'Dans un futur lointain, la planète Arrakis, ou Dune, est la seule source de l\'épice, une substance vitale pour le voyage spatial. Paul Atréides, héritier de la Maison Atréides, voit sa famille trahie et détruite par la Maison Harkonnen, rivale et maîtresse d\'Arrakis. Fuyant dans le désert, Paul rejoint les Fremen, les habitants de la planète, et découvre qu\'il pourrait être l\'élu d\'une ancienne prophétie. Alors qu\'il lutte pour venger sa famille et prendre le contrôle de l\'épice, Paul doit faire face à des enjeux politiques, religieux et écologiques qui définiront l\'avenir de l\'univers.', 4, 'img/sf/dune.jpg', 9780966848025, 32),
('SCOR', 'La route ', 'Cormac McCarthy', '2006-03-02', 'Dans un monde post-apocalyptique dévasté, un père et son jeune fils parcourent une terre stérile, balayée par un froid glacial. Leur survie dépend de leur capacité à trouver de la nourriture et à se protéger des rares survivants, souvent violents et cannibales. Tandis qu\'ils avancent vers la mer, espérant un refuge, le père tente d\'inculquer à son fils des valeurs humaines, malgré la barbarie du monde qui les entoure. Le roman explore l\'amour filial, la lutte pour la survie et la perte d\'humanité dans un environnement où l\'espoir semble avoir disparu. C\'est plus concis, j\'espère', 4, 'img/sf/laroute.jpg', 9780968163723, 33),
('RTES', 'test4', 'test3', '2025-04-01', 'bieqssdz', 1, 'img/roman/anatomy.jpeg', 12345678, 37);

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `pseudo` varchar(20) NOT NULL,
  `mdp` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `genre`
--
ALTER TABLE `genre`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `livre`
--
ALTER TABLE `livre`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ISBN` (`ISBN`),
  ADD KEY `genre` (`genre`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`pseudo`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `genre`
--
ALTER TABLE `genre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `livre`
--
ALTER TABLE `livre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `livre`
--
ALTER TABLE `livre`
  ADD CONSTRAINT `livre_ibfk_1` FOREIGN KEY (`genre`) REFERENCES `genre` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
