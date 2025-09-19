
--
-- Database: `full-shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `categorie`
--

CREATE TABLE `categorie` (
  `NCAT` int(11) NOT NULL,
  `LIBELLE` varchar(255) NOT NULL,
  `DESCRIPTION` text NOT NULL,
  `AJOUT` text NOT NULL
);

--
-- Dumping data for table `categorie`
--

INSERT INTO `categorie` (`NCAT`, `LIBELLE`, `DESCRIPTION`, `AJOUT`) VALUES
(1, 'Informatique', 'null', 'null'),
(2, 'Vestimentaire', 'null', 'null'),
(3, 'Pharmaceutique', 'medicaments', 'null'),
(4, 'Mobilier', 'nul', 'null'),
(5, 'Corps humain', 'null', 'null');

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `NCLI` int(11) NOT NULL,
  `NOM` varchar(255) NOT NULL,
  `PRENOM` varchar(255) NOT NULL,
  `ADRESSE` varchar(255) NOT NULL,
  `EMAIL` varchar(255) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `TELEPHONE` varchar(20) NOT NULL,
  `PHOTO` text NOT NULL,
  `STATUT` mediumtext DEFAULT 'actif',
  `DATE_INSCRIPTION` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `SEXE` char(1) NOT NULL
);

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`NCLI`, `NOM`, `PRENOM`, `ADRESSE`, `EMAIL`, `PASSWORD`, `TELEPHONE`, `PHOTO`, `STATUT`, `DATE_INSCRIPTION`, `SEXE`) VALUES
(1, 'NDOUOLO', 'GRACE CHATEL', 'sdf', 'ndouologracechatel@gmail.com', 'b7b922691909be357a2524d830d4b2ba635bea79', '065590714', 'images.jpg', 'actif', '2023-07-27 00:33:23', ''),
(20, 'OLASS', 'Rick', 'sdf', 'rickolas@gmail.com', 'b9ab5d34593724ab32ad0f7d13d88750b7414e7b', '066282783', 'anonymity.jpg', 'actif', '2023-07-27 04:37:09', 'M'),
(21, 'WASS', 'FLAMME', 'inconnu', 'flammewassangou2004@gmail.com', 'b7b922691909be357a2524d830d4b2ba635bea79', '065590714', 'anonymity.jpg', 'actif', '2023-07-27 04:37:14', 'M'),
(22, 'F', 'FLAMME', 'dzd', 'ardan@gmail.com', 'b7b922691909be357a2524d830d4b2ba635bea79', '802830820', 'images.jpg', 'actif', '2023-07-27 02:32:23', 'M');

-- --------------------------------------------------------

--
-- Table structure for table `commande`
--

CREATE TABLE `commande` (
  `NCOM` int(11) NOT NULL,
  `NCLI` int(11) NOT NULL,
  `DATECOM` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `NPRO` int(11) NOT NULL,
  `QCOM` int(11) NOT NULL
);

--
-- Dumping data for table `commande`
--

INSERT INTO `commande` (`NCOM`, `NCLI`, `DATECOM`, `NPRO`, `QCOM`) VALUES
(1, 1, '2023-07-27 05:40:12', 9, 1),
(2, 1, '2023-07-27 06:07:42', 1, 1),
(3, 1, '2023-07-27 06:07:48', 1, 3),
(4, 1, '2023-07-27 06:10:17', 2, 7),
(5, 1, '2023-07-27 10:49:21', 6, 1),
(6, 1, '2023-07-27 10:52:29', 8, 1),
(7, 1, '2023-07-27 10:52:38', 4, 7);

-- --------------------------------------------------------

--
-- Table structure for table `commentaire`
--

CREATE TABLE `commentaire` (
  `NCOM` int(11) NOT NULL,
  `NPRO` int(11) NOT NULL,
  `NCLI` int(11) NOT NULL,
  `CONTENU` text NOT NULL,
  `DATE` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
);

--
-- Dumping data for table `commentaire`
--

INSERT INTO `commentaire` (`NCOM`, `NPRO`, `NCLI`, `CONTENU`, `DATE`) VALUES
(1, 4, 1, 'cette paire de chaussure est trop petite', '2023-07-26 21:26:23'),
(14, 9, 1, 'jolie', '2023-07-26 21:26:23'),
(15, 9, 1, 'super', '2023-07-26 21:26:23'),
(16, 9, 1, 'super', '2023-07-26 21:26:23'),
(17, 9, 1, 'c est un bon truc', '2023-07-26 21:26:23'),
(18, 4, 1, 'super', '2023-07-26 21:26:23'),
(19, 9, 20, 'jolie', '2023-07-26 21:26:23'),
(20, 9, 20, 'dingue', '2023-07-26 21:26:23'),
(21, 9, 20, 'dingue', '2023-07-26 21:26:23'),
(22, 9, 20, 'dingue', '2023-07-26 21:26:23'),
(23, 9, 20, 'j achete', '2023-07-26 21:26:23'),
(24, 9, 20, 'j achete', '2023-07-26 21:26:23'),
(25, 9, 20, 's', '2023-07-26 21:26:23'),
(26, 9, 20, 'ce bras est super muscler', '2023-07-26 21:26:23'),
(27, 3, 20, 'c est un bon dd', '2023-07-26 21:26:23'),
(28, 9, 1, 'audij', '2023-07-26 21:26:23'),
(29, 9, 1, 'demain', '2023-07-26 21:32:16'),
(30, 9, 1, 'j aime bien', '2023-07-26 22:19:59'),
(31, 9, 1, 'salut', '2023-07-26 22:20:31'),
(32, 9, 1, 'salut', '2023-07-26 22:22:54'),
(33, 9, 1, 'd\r\n', '2023-07-26 22:23:06'),
(34, 9, 1, 'd', '2023-07-26 22:25:01'),
(35, 9, 1, 'comment', '2023-07-26 22:35:46'),
(36, 9, 1, 'comment', '2023-07-26 22:36:31'),
(37, 9, 1, 'g', '2023-07-27 01:13:56');

-- --------------------------------------------------------

--
-- Table structure for table `fournisseur`
--

CREATE TABLE `fournisseur` (
  `NFOUR` int(11) NOT NULL,
  `NOM` varchar(255) NOT NULL,
  `PRENOM` varchar(255) NOT NULL,
  `ADRESSE` varchar(255) NOT NULL,
  `EMAIL` varchar(255) NOT NULL,
  `TELEPHONE` varchar(255) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `PHOTO` text NOT NULL
);

--
-- Dumping data for table `fournisseur`
--

INSERT INTO `fournisseur` (`NFOUR`, `NOM`, `PRENOM`, `ADRESSE`, `EMAIL`, `TELEPHONE`, `PASSWORD`, `PHOTO`) VALUES
(1, 'OLA', ' DICONE', '66 rue de la MORT_QUI_TUE', 'four1@shop?cg', '064449944', 'super', ''),
(2, 'DIANZINGA', ' BORGESSE', '66 rue de la MORT_QUI_TUE', 'four1@shop.cg', '064449944', 'super', '');

-- --------------------------------------------------------

--
-- Table structure for table `produit`
--

CREATE TABLE `produit` (
  `NPRO` int(11) NOT NULL,
  `LIBELLE` text NOT NULL,
  `DESCRIPTION` text DEFAULT NULL,
  `PRIX` int(11) DEFAULT NULL,
  `NCAT` int(11) NOT NULL,
  `NFOUR` int(11) NOT NULL,
  `DATE_AJOUT` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `QSTOCK` int(11) DEFAULT NULL,
  `IMAGE1` text NOT NULL DEFAULT 'image/produit/commun.jpg',
  `IMAGE2` text DEFAULT NULL,
  `IMAGE3` text DEFAULT NULL
);

--
-- Dumping data for table `produit`
--

INSERT INTO `produit` (`NPRO`, `LIBELLE`, `DESCRIPTION`, `PRIX`, `NCAT`, `NFOUR`, `DATE_AJOUT`, `QSTOCK`, `IMAGE1`, `IMAGE2`, `IMAGE3`) VALUES
(1, 'souris hp', 'souris tres lice , le fils flexible rafistoler a la main', 1500, 1, 1, '2023-07-27 06:10:09', 30, 'commun.jpg', NULL, NULL),
(2, 'clavier', 'clavier souple mais les touches ( F1,A,D,K,B) ont un pb d\'humidité veillez taper tres fort  ;-)  ', 3000, 1, 1, '2023-07-10 06:10:05', 30, 'commun.jpg', NULL, NULL),
(3, 'disque dure', '16 mO ssd origine unique dans tout le quartier', 25000, 1, 1, '2023-07-10 06:10:03', 30, 'commun.jpg', NULL, NULL),
(4, 'Air max 360', 'Dedicassé par JC le seul a avoir dunker satan', 15000, 2, 1, '2023-07-10 06:10:01', 30, 'commun.jpg', NULL, NULL),
(5, 'cle usb', 'stockage infini', 40000, 1, 2, '2023-07-27 06:09:59', 30, 'commun.jpg', NULL, NULL),
(6, 'paracetamol', 'efficace contre les maux de tete,mais utliser au congo pour tout[efficace contre les grossesse]', 300, 3, 2, '2023-07-27 06:09:57', 30, 'commun.jpg', NULL, NULL),
(7, 'eferalgan', 'efficace contre la gueule de bois, contient du paracetamol ,[abus dangeureux pour le foie]', 2000, 3, 2, '2023-07-10 06:09:54', 30, 'commun.jpg', NULL, NULL),
(8, 'canapé', 'fauteuille assez vieux', 10000, 4, 1, '2023-07-27 06:09:52', 30, 'commun.jpg', NULL, NULL),
(9, 'Bras gauche', 'Bras humain en bonne etat la deces remonte a mardi dernier tres bien conservé', 75000, 5, 2, '2023-07-27 04:01:50', 30, 'commun.jpg', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`NCAT`),
  ADD UNIQUE KEY `j` (`NCAT`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`NCLI`,`EMAIL`);

--
-- Indexes for table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`NCOM`),
  ADD KEY `FK_commande_produit` (`NPRO`),
  ADD KEY `FK_commande_client` (`NCLI`);

--
-- Indexes for table `commentaire`
--
ALTER TABLE `commentaire`
  ADD PRIMARY KEY (`NCOM`) USING BTREE,
  ADD KEY `FK_commentaire_produit` (`NPRO`),
  ADD KEY `FK_commentaire_client` (`NCLI`);

--
-- Indexes for table `fournisseur`
--
ALTER TABLE `fournisseur`
  ADD PRIMARY KEY (`NFOUR`),
  ADD UNIQUE KEY `I` (`NFOUR`);

--
-- Indexes for table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`NPRO`),
  ADD KEY `FK__categorie` (`NCAT`),
  ADD KEY `FK__fournisseur` (`NFOUR`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `NCAT` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `NCLI` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `commande`
--
ALTER TABLE `commande`
  MODIFY `NCOM` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `commentaire`
--
ALTER TABLE `commentaire`
  MODIFY `NCOM` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `fournisseur`
--
ALTER TABLE `fournisseur`
  MODIFY `NFOUR` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `produit`
--
ALTER TABLE `produit`
  MODIFY `NPRO` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `FK_commande_client` FOREIGN KEY (`NCLI`) REFERENCES `client` (`NCLI`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `FK_commande_produit` FOREIGN KEY (`NPRO`) REFERENCES `produit` (`NPRO`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `commentaire`
--
ALTER TABLE `commentaire`
  ADD CONSTRAINT `FK_commentaire_client` FOREIGN KEY (`NCLI`) REFERENCES `client` (`NCLI`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `FK_commentaire_produit` FOREIGN KEY (`NPRO`) REFERENCES `produit` (`NPRO`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `produit`
--
ALTER TABLE `produit`
  ADD CONSTRAINT `FK__categorie` FOREIGN KEY (`NCAT`) REFERENCES `categorie` (`NCAT`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK__fournisseur` FOREIGN KEY (`NFOUR`) REFERENCES `fournisseur` (`NFOUR`) ON DELETE CASCADE ON UPDATE CASCADE;
