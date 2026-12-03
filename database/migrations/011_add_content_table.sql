-- 011: shared "Coffee Library" content table (picture, two facts, keyword)
CREATE TABLE IF NOT EXISTS tblContent (
                                          contentId INT NOT NULL AUTO_INCREMENT,
                                          title VARCHAR(100) NOT NULL,
    keyword VARCHAR(50) NOT NULL,
    factOne VARCHAR(255) NOT NULL,
    factTwo VARCHAR(255) NOT NULL,
    mimeType VARCHAR(50) NOT NULL,
    byteSize INT NOT NULL,
    imageData MEDIUMBLOB NOT NULL,
    createdAt TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (contentId),
    KEY idx_content_keyword (keyword)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;