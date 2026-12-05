CREATE DATABASE IF NOT EXISTS `wp_miniSite` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `wp_miniSite`;

CREATE TABLE IF NOT EXISTS `tblUser` (
  `firstName` varchar(255) NOT NULL,
  `lastName` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `userID` int(11) NOT NULL AUTO_INCREMENT,
  `isAdmin` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`userID`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `tblCoffee` (
  `coffeeName` varchar(255) NOT NULL,
  `roaster` varchar(255) NOT NULL,
  `roast` varchar(255) NOT NULL,
  `process` varchar(255) NOT NULL,
  `notes` mediumtext NOT NULL,
  `coffeeId` int(11) NOT NULL AUTO_INCREMENT,
  `userID` int(11) NOT NULL,
  PRIMARY KEY (`coffeeId`),
  UNIQUE KEY `userID` (`userID`,`coffeeName`),
  CONSTRAINT `fk_coffee_user` FOREIGN KEY (`userID`) REFERENCES `tblUser` (`userID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `tblMethod` (
  `methodId` int(11) NOT NULL AUTO_INCREMENT,
  `methodName` varchar(50) NOT NULL,
  `defaultCoffeeGrams` int(11) NOT NULL DEFAULT 15,
  `defaultWaterGrams` int(11) NOT NULL DEFAULT 225,
  `defaultWaterTemp` int(11) NOT NULL DEFAULT 202,
  `defaultGrindSize` varchar(50) NOT NULL DEFAULT 'Medium-fine',
  `defaultBloomTime` int(11) NOT NULL DEFAULT 45,
  `defaultTotalSeconds` int(11) NOT NULL DEFAULT 180,
  PRIMARY KEY (`methodId`),
  UNIQUE KEY `uq_method_name` (`methodName`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `tblBrew` (
  `coffeeGrams` int(11) NOT NULL,
  `waterGrams` int(11) DEFAULT NULL,
  `brewDate` date NOT NULL,
  `waterTemp` int(11) DEFAULT NULL,
  `grindSize` varchar(255) NOT NULL,
  `bloomTime` int(11) DEFAULT NULL,
  `totalSeconds` int(11) NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `brewNotes` mediumtext NOT NULL,
  `brewID` int(11) NOT NULL AUTO_INCREMENT,
  `userID` int(11) NOT NULL,
  `coffeeId` int(11) NOT NULL,
  `methodId` int(11) NOT NULL,
  PRIMARY KEY (`brewID`),
  KEY `fk_brew_user` (`userID`),
  KEY `fk_brew_coffee` (`coffeeId`),
  KEY `fk_brew_method` (`methodId`),
  CONSTRAINT `fk_brew_coffee` FOREIGN KEY (`coffeeId`) REFERENCES `tblCoffee` (`coffeeId`) ON DELETE CASCADE,
  CONSTRAINT `fk_brew_method` FOREIGN KEY (`methodId`) REFERENCES `tblMethod` (`methodId`),
  CONSTRAINT `fk_brew_user` FOREIGN KEY (`userID`) REFERENCES `tblUser` (`userID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `tblCoffeeImage` (
  `imageId` int(11) NOT NULL AUTO_INCREMENT,
  `coffeeId` int(11) NOT NULL,
  `mimeType` varchar(50) NOT NULL,
  `byteSize` int(10) unsigned NOT NULL,
  `imageData` mediumblob NOT NULL,
  `uploadedAt` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`imageId`),
  UNIQUE KEY `uq_coffee_image` (`coffeeId`),
  CONSTRAINT `fk_coffee_image_coffee` FOREIGN KEY (`coffeeId`) REFERENCES `tblCoffee` (`coffeeId`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tblContent` (
    `contentId` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(100) NOT NULL,
    `keyword` varchar(50) NOT NULL,
    `factOne` varchar(255) NOT NULL,
    `factTwo` varchar(255) NOT NULL,
    `mimeType` varchar(50) NOT NULL,
    `byteSize` int(11) NOT NULL,
    `imageData` mediumblob NOT NULL,
    `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`contentId`),
    KEY `idx_content_keyword` (`keyword`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `tblMethod`
    (`methodId`, `methodName`, `defaultCoffeeGrams`, `defaultWaterGrams`, `defaultWaterTemp`, `defaultGrindSize`, `defaultBloomTime`, `defaultTotalSeconds`)
VALUES
    (1, 'Pour over', 15, 225, 202, 'Medium-fine', 45, 180),
    (2, 'French press', 30, 450, 200, 'Coarse', 30, 240),
    (3, 'AeroPress', 15, 200, 195, 'Medium-fine', 0, 120),
    (4, 'Espresso', 18, 36, 200, 'Fine', 0, 30),
    (5, 'Moka pot', 20, 200, 205, 'Fine', 0, 240),
    (6, 'Cold brew', 60, 600, 100, 'Coarse', 0, 720),
    (7, 'Automatic drip', 30, 500, 200, 'Medium', 0, 300);