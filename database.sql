-- بساتيـن الجنّة (Gardens of Paradise) Database Schema
-- MySQL Database for Arabic Blog Website
-- Compatible with Hostinger Shared Hosting

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Database creation (comment out if already created by hosting)
-- CREATE DATABASE IF NOT EXISTS `shafiustblog` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE `shafiustblog`;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin user: username=admin, password=Admin@123456
INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'admin', 'admin@basateenaljannah.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW());

-- --------------------------------------------------------
-- Table structure for table `categories`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample categories
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`) VALUES
(1, 'الإيمان والعقيدة', 'faith-and-creed', 'مقالات حول الإيمان والعقيدة الإسلامية', NOW()),
(2, 'الفقه والأحكام', 'jurisprudence', 'فتاوى وأحكام شرعية', NOW()),
(3, 'القرآن الكريم', 'quran', 'تفسير وتدبر القرآن الكريم', NOW()),
(4, 'الحديث الشريف', 'hadith', 'شروحات الأحاديث النبوية', NOW()),
(5, 'التزكية والأخلاق', 'ethics', 'مقالات في التزكية والأخلاق الإسلامية', NOW());

-- --------------------------------------------------------
-- Table structure for table `tags`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `tags`;
CREATE TABLE `tags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample tags
INSERT INTO `tags` (`id`, `name`, `slug`, `created_at`) VALUES
(1, 'توحيد', 'tawheed', NOW()),
(2, 'صلاة', 'prayer', NOW()),
(3, 'صيام', 'fasting', NOW()),
(4, 'زكاة', 'zakat', NOW()),
(5, 'حج', 'hajj', NOW()),
(6, 'أخلاق', 'morals', NOW()),
(7, 'تفسير', 'tafseer', NOW());

-- --------------------------------------------------------
-- Table structure for table `pdfs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `pdfs`;
CREATE TABLE `pdfs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `size` bigint(20) NOT NULL,
  `upload_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `category_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `pdfs_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample PDFs
INSERT INTO `pdfs` (`id`, `filename`, `file_path`, `title`, `description`, `size`, `upload_date`, `category_id`) VALUES
(1, 'sample-faith.pdf', '/uploads/pdfs/sample-faith.pdf', 'أركان الإيمان', 'كتاب شامل عن أركان الإيمان الستة', 1048576, NOW(), 1),
(2, 'sample-prayer.pdf', '/uploads/pdfs/sample-prayer.pdf', 'دليل الصلاة الكامل', 'شرح تفصيلي لأحكام الصلاة', 2097152, NOW(), 2);

-- --------------------------------------------------------
-- Table structure for table `posts`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `posts`;
CREATE TABLE `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `slug` varchar(255) NOT NULL,
  `meta_title` varchar(70) DEFAULT NULL,
  `meta_description` varchar(160) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `pdf_id` int(11) DEFAULT NULL,
  `views_count` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_published` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  KEY `pdf_id` (`pdf_id`),
  KEY `is_published` (`is_published`),
  KEY `is_featured` (`is_featured`),
  CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `posts_ibfk_2` FOREIGN KEY (`pdf_id`) REFERENCES `pdfs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample posts
INSERT INTO `posts` (`id`, `title`, `content`, `slug`, `meta_title`, `meta_description`, `meta_keywords`, `featured_image`, `category_id`, `pdf_id`, `views_count`, `is_featured`, `is_published`, `created_at`) VALUES
(1, 'مرحبا بكم في بساتين الجنة', '<p>بسم الله الرحمن الرحيم</p><p>الحمد لله رب العالمين، والصلاة والسلام على أشرف المرسلين، سيدنا محمد وعلى آله وصحبه أجمعين.</p><p>نرحب بكم في موقع بساتين الجنة، حيث نسعى لنشر العلم الشرعي الصحيح، والتوجيه النافع، والموعظة الحسنة.</p><p>نسأل الله تعالى أن ينفع بهذا الموقع، وأن يجعله في ميزان حسناتنا يوم القيامة.</p>', 'welcome-to-gardens-of-paradise', 'مرحبا بكم في بساتين الجنة', 'موقع إسلامي شامل يقدم مقالات في العقيدة والفقه والتزكية', 'إسلام، عقيدة، فقه، قرآن', NULL, 1, 1, 125, 1, 1, NOW()),
(2, 'أهمية طلب العلم الشرعي', '<p>إن طلب العلم الشرعي فريضة على كل مسلم ومسلمة، وقد قال النبي صلى الله عليه وسلم: "طلب العلم فريضة على كل مسلم".</p><p>والعلم الشرعي هو ميراث الأنبياء، وطريق الهداية، ونور القلوب.</p><p>في هذا المقال نتناول:</p><ul><li>فضل العلم وأهله</li><li>أنواع العلم الشرعي</li><li>كيفية طلب العلم</li><li>آداب طالب العلم</li></ul>', 'importance-of-islamic-knowledge', 'أهمية طلب العلم الشرعي', 'مقال شامل عن فضل طلب العلم الشرعي وأهميته في حياة المسلم', 'طلب العلم، فضل العلم، علم شرعي', NULL, 1, NULL, 89, 1, 1, NOW()),
(3, 'أركان الإسلام الخمسة', '<p>بني الإسلام على خمس: شهادة أن لا إله إلا الله وأن محمدا رسول الله، وإقام الصلاة، وإيتاء الزكاة، وصوم رمضان، وحج البيت لمن استطاع إليه سبيلا.</p><p>هذه الأركان هي الأساس الذي يقوم عليه دين الإسلام، وهي واجبة على كل مسلم بالغ عاقل.</p>', 'five-pillars-of-islam', 'أركان الإسلام الخمسة - بساتين الجنة', 'شرح مفصل لأركان الإسلام الخمسة وأهميتها في حياة المسلم', 'أركان الإسلام، شهادة، صلاة، زكاة، صوم، حج', NULL, 2, 2, 156, 0, 1, NOW()),
(4, 'فضل قراءة القرآن الكريم', '<p>القرآن الكريم هو كلام الله تعالى المنزل على سيدنا محمد صلى الله عليه وسلم، وهو أعظم كتاب على وجه الأرض.</p><p>قال تعالى: "إِنَّ هَٰذَا الْقُرْآنَ يَهْدِي لِلَّتِي هِيَ أَقْوَمُ"</p><p>وقد حثنا النبي صلى الله عليه وسلم على قراءة القرآن وتدبره، فقال: "اقرؤوا القرآن فإنه يأتي يوم القيامة شفيعا لأصحابه".</p>', 'virtues-of-quran-recitation', 'فضل قراءة القرآن الكريم', 'مقال عن فضائل قراءة القرآن الكريم وآداب التلاوة', 'القرآن، تلاوة، فضل القرآن', NULL, 3, NULL, 98, 0, 1, NOW()),
(5, 'الأخلاق في الإسلام', '<p>حسن الخلق من أعظم ما يقرب العبد من ربه، وقد كان النبي صلى الله عليه وسلم أحسن الناس خلقا.</p><p>قال تعالى واصفا نبيه: "وَإِنَّكَ لَعَلَىٰ خُلُقٍ عَظِيمٍ"</p><p>وقال النبي صلى الله عليه وسلم: "إنما بعثت لأتمم مكارم الأخلاق".</p>', 'morals-in-islam', 'الأخلاق في الإسلام', 'أهمية الأخلاق الحميدة في الإسلام ومكانتها عند الله تعالى', 'أخلاق، حسن الخلق، آداب إسلامية', NULL, 5, NULL, 67, 0, 1, NOW());

-- --------------------------------------------------------
-- Table structure for table `post_tags`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `post_tags`;
CREATE TABLE `post_tags` (
  `post_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL,
  PRIMARY KEY (`post_id`, `tag_id`),
  KEY `tag_id` (`tag_id`),
  CONSTRAINT `post_tags_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `post_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample post-tag relationships
INSERT INTO `post_tags` (`post_id`, `tag_id`) VALUES
(1, 1),
(2, 1),
(3, 1), (3, 2), (3, 3), (3, 4), (3, 5),
(4, 7),
(5, 6);

-- --------------------------------------------------------
-- Table structure for table `downloads`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `downloads`;
CREATE TABLE `downloads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pdf_id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `downloaded_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `pdf_id` (`pdf_id`),
  KEY `post_id` (`post_id`),
  CONSTRAINT `downloads_ibfk_1` FOREIGN KEY (`pdf_id`) REFERENCES `pdfs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `downloads_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample download records
INSERT INTO `downloads` (`id`, `pdf_id`, `post_id`, `ip_address`, `downloaded_at`) VALUES
(1, 1, 1, '192.168.1.1', NOW()),
(2, 2, 3, '192.168.1.2', NOW()),
(3, 1, 1, '192.168.1.3', NOW());

-- --------------------------------------------------------
-- Table structure for table `contact_messages`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `is_read` (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample contact messages
INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `created_at`) VALUES
(1, 'أحمد محمد', 'ahmed@example.com', 'استفسار عن المحتوى', 'السلام عليكم، أود الاستفسار عن إمكانية طلب مواضيع معينة', 0, NOW()),
(2, 'فاطمة علي', 'fatima@example.com', 'شكر وتقدير', 'جزاكم الله خيرا على هذا الموقع المفيد', 1, NOW());

COMMIT;
