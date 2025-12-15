-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 16, 2024 at 09:13 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `developers`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(10) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` longtext NOT NULL,
  `image` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id`, `title`, `content`, `image`) VALUES
(10, 'Манай компаний тухай', '<div id=\"pgc-w5d0dcc3394ac1-0-0\" class=\"panel-grid-cell\">\n<div id=\"panel-w5d0dcc3394ac1-0-0-0\" class=\"so-panel widget widget_sow-editor panel-first-child panel-last-child\" data-index=\"0\">\n<div class=\"so-widget-sow-editor so-widget-sow-editor-base\">\n<div class=\"siteorigin-widget-tinymce textwidget\">\n<p class=\"text_all_p_tag_css\">HOMEX Real Estate Agency нь 2024 оноос үйл ажиллагаагаа явуулж эхэлж буй Монголын томоохон худалдаа, үйлчилгээний чиглэлийн үл хөдлөх хөрөнгийн байгууллага юм. Оффис, худалдаа үйлчилгээ, үйлдвэрлэл, газрын чиглэлээр дагнан ажиллаж арвин туршлага хуримтлуулсан хамт олон танд үйлчилгээ үзүүлэхийг зорьж ажиллагаагаа явуулж байна. Бид мэргэжлийн, чанартай, бизнесийн ёс зүйтэй байдлыг эрхэмлэн ажиллагаг бөгөөд үйлчлэгч таны хэрэгцээ шаардлагад бүрэн нийцсэн үл хөдлөх хөрөнгийн дараах цогц үйлчилгээг санал болгаж байна. Үүнд: - Үл хөдлөх хөрөнгө зуучлалийн үйлчилгээ\n- Худалдагч, түрээслэгчийг төлөөлөх\n- Үл хөдлөх хөрөнгө худалдан авах, зарах\n- Үл хөдлөх хөрөнгийн менежмент</p>\n<div id=\"pgc-w5d0dcc3394ac1-0-0\" class=\"panel-grid-cell\">\n<div id=\"panel-w5d0dcc3394ac1-0-0-0\" class=\"so-panel widget widget_sow-editor panel-first-child panel-last-child\" data-index=\"0\">\n<div class=\"so-widget-sow-editor so-widget-sow-editor-base\">\n<div class=\"siteorigin-widget-tinymce textwidget\">\n<p class=\"text_all_p_tag_css\"></p>\n</div>\n</div>\n</div>\n</div>\n</div>\n</div>\n</div>\n</div>', 'condos-pool.png');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `aid` int(10) NOT NULL,
  `auser` varchar(50) NOT NULL,
  `aemail` varchar(50) NOT NULL,
  `apass` varchar(50) NOT NULL,
  `adob` date NOT NULL,
  `aphone` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`aid`, `auser`, `aemail`, `apass`, `adob`, `aphone`) VALUES
(2, 'disha', 'disha@gmail.com', 'disha', '1999-02-02', '9689689698'),
(6, 'final', 'final@gmail.com', 'final', '2020-04-29', '7979656578'),
(7, 'test', 'test@gmail.com', 'test', '2020-04-29', '8997979765'),
(8, 'check', 'check@gmail.com', 'check', '2020-04-29', '8979785688'),
(9, 'admin', 'admin@gmail.com', 'admin', '1999-12-06', '9878786545');

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `cid` int(50) NOT NULL,
  `cname` varchar(100) NOT NULL,
  `sid` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`cid`, `cname`, `sid`) VALUES
(9, 'Улаанбаатар', 3),
(10, 'Улаанбаатар', 2),
(11, 'Улаанбаатар', 2),
(13, 'Улаанбаатар', 3);

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `cid` int(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `message` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`cid`, `name`, `email`, `phone`, `subject`, `message`) VALUES
(2, 'demo', 'demo@gmail.com', '9765989689', 'demo', 'demo'),
(4, 'test', 'test@gmail.com', '7976976979', 'test', 'test'),
(5, 'final', 'final@gmail.com', '7697967967', 'final', 'final'),
(6, 'disha', 'disha@gmail.com', '7898797696', 'demo', 'demo'),
(7, 'TUMIYO', 'demo@gmail.com', '99355904', 'gg', 'aopasodd'),
(8, 'Anand', 'annd@gmai.com', '901923903', 'gGGG', 'tusul gg'),
(9, 'sdasd', 'asdasd', '23423523', 'asda', 'asd');

-- --------------------------------------------------------

--
-- Table structure for table `property`
--

CREATE TABLE `property` (
  `pid` int(50) NOT NULL,
  `title` varchar(200) NOT NULL,
  `pcontent` longtext NOT NULL,
  `type` varchar(100) NOT NULL,
  `bhk` varchar(50) NOT NULL,
  `stype` varchar(100) NOT NULL,
  `bedroom` int(50) NOT NULL,
  `bathroom` int(50) NOT NULL,
  `balcony` int(50) NOT NULL,
  `kitchen` int(50) NOT NULL,
  `hall` int(50) NOT NULL,
  `floor` varchar(50) NOT NULL,
  `size` int(50) NOT NULL,
  `price` int(50) NOT NULL,
  `location` varchar(200) NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `pimage` varchar(300) NOT NULL,
  `pimage1` varchar(300) NOT NULL,
  `pimage2` varchar(300) NOT NULL,
  `pimage3` varchar(300) NOT NULL,
  `pimage4` varchar(300) NOT NULL,
  `uid` int(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `mapimage` varchar(300) NOT NULL,
  `topmapimage` varchar(300) NOT NULL,
  `groundmapimage` varchar(300) NOT NULL,
  `totalfloor` varchar(50) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property`
--

INSERT INTO `property` (`pid`, `title`, `pcontent`, `type`, `bhk`, `stype`, `bedroom`, `bathroom`, `balcony`, `kitchen`, `hall`, `floor`, `size`, `price`, `location`, `city`, `state`, `pimage`, `pimage1`, `pimage2`, `pimage3`, `pimage4`, `uid`, `status`, `mapimage`, `topmapimage`, `groundmapimage`, `totalfloor`, `date`) VALUES
(11, 'Нүхтийн хаус', '<p>tailbaruud&nbsp;</p>', 'оффис', '2 өрөө', 'Худалдах', 0, 2, 3, 4, 5, '3р давхар', 200, 150000000, 'Нүхтийн ам P блок', 'Улаанбаатар', 'Нүхт', '1.jpg', '2.jpg', '3.jpg', '4.jpg', '5.jpg', 15, 'Зарагдсан', '', '', '', '', '2024-04-03 00:28:14'),
(14, 'Нүхт хотхон', '<p>nemelt tailbar;</p>', 'Орон сууц', '3 өрөө', 'Түрээс', 3, 2, 2, 1, 1, '2р давхар', 60, 350000000, 'Нүхтийн ам А блок', 'Улаанбаатар', 'Нүхт', '1.jpg', '2.jpg', '3.jpg', '4.jpg', '5.jpg', 15, 'Зарагдаагүй', '', '', '', '', '2024-04-03 00:40:48'),
(15, 'Нүхт хотхон', '<p>tailbar oruulna;</p>', 'Орон сууц', '2 өрөө', 'Түрээс', 2, 2, 1, 1, 1, '2р давхар', 100, 150500000, 'Нүхтийн ам Р блок', 'Улаанбаатар', 'Нүхт', '01.jpg', '02.jpg', '03.jpg', '04.jpg', '05.jpg', 15, 'Зарагдаагүй', '', '', '', '', '2024-04-03 14:45:49'),
(17, 'Нүхт хотхон', '<p>tailbaruud;</p>', 'Орон сууц', '2 өрөө', 'Түрээс', 2, 2, 1, 1, 1, '2р давхар', 70, 555000000, 'Нүхтийн ам O блок', 'Улаанбаатар', 'Нүхт', '01.jpg', '02.jpg', '03.jpg', '04.jpg', '05.jpg', 21, 'Зарагдаагүй', '', '', '', '', '2024-04-03 17:47:40'),
(18, 'Нүхт хотхон', '<p>tailbar;</p>', 'Орон сууц', '2 өрөө', 'Худалдах', 3, 3, 2, 1, 2, '1р давхар', 50, 200000000, 'Нүхтийн ам L блок', 'Улаанбаатар', 'Нүхт', '1.jpg', '2.jpg', '3.jpg', '4.jpg', '5.jpg', 21, 'Зарагдаагүй', '', '', '', '', '2024-04-03 17:54:06'),
(19, 'Арцатын хаус', '<p>test tailbar;</p>', 'Орон сууц', '2 өрөө', 'Худалдах', 2, 2, 1, 1, 1, '1р давхар', 55, 650000000, '2р гудам', 'Улаанбаатар', 'Арцат', '11.jpg', '22.jpg', '33.jpg', '44.jpg', '55.jpg', 15, 'Зарагдаагүй', 'house-floor-plan.png', '', '', '', '2024-04-03 20:12:38'),
(20, 'Үйлчилгээний оффис', '<p>tailbaruud.</p>', 'Оффис', '1,2 өрөө', 'Худалдах', 0, 4, 10, 2, 5, '5р давхар', 500, 250000000, 'Хойд гүн', 'Улаанбаатар', 'Сүхбаатар дүүрэг, 1р хороо', '01.jpg', '02.jpg', '03.jpg', '04.jpg', '05.jpg', 15, 'Зарагдаагүй', 'floor.jpg', 'basement.jpg', 'ground.jpg', '12 Floor', '2024-04-03 20:30:34');

-- --------------------------------------------------------

--
-- Table structure for table `state`
--

CREATE TABLE `state` (
  `sid` int(50) NOT NULL,
  `sname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `state`
--

INSERT INTO `state` (`sid`, `sname`) VALUES
(2, 'Яармаг'),
(3, 'Арцат'),
(4, 'Зайсан'),
(7, 'Нүхт'),
(9, 'Яармаг'),
(10, 'Сонгинохайрхан'),
(15, 'Баянзүрх');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `uid` int(50) NOT NULL,
  `uname` varchar(100) NOT NULL,
  `uemail` varchar(100) NOT NULL,
  `uphone` varchar(20) NOT NULL,
  `upass` varchar(50) NOT NULL,
  `utype` varchar(50) NOT NULL,
  `uimage` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`uid`, `uname`, `uemail`, `uphone`, `upass`, `utype`, `uimage`) VALUES
(14, 'admin', 'admin@gmail.com', '9876543210', 'admin', 'Хэрэглэгч', '3.jpg'),
(15, 'Bataa', 'bataa@realtor.com', '9878678678', 'aryan', 'Агент', '2.jpg'),
(16, 'demo', 'demo@realtor.com', '7976976979', 'demo', 'Хэрэглэгч', '1.jpg'),
(21, 'Purvee', 'purvee@realtor.com', '7976956956', 'disha', 'Агент', '2.jpg'),
(22, 'Anand', 'anand@realtor.com', '8997897869', 'disha', 'Агент', '1.jpg'),
(23, 'testing', 'testing@realtor.com', '9869596597', 'testing', 'Хамтрагч', '1.jpg'),
(24, 'Tumee', 'tumee@realtor.com', '9689698697', 'some', 'Хамтрагч', '3.jpg'),
(25, 'test', 'test12@gmail.com', '9798678969', 'test', 'Хамтрагч', 'avatar-3.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `property`
--
ALTER TABLE `property`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `state`
--
ALTER TABLE `state`
  ADD PRIMARY KEY (`sid`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `aid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `cid` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `cid` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `property`
--
ALTER TABLE `property`
  MODIFY `pid` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `state`
--
ALTER TABLE `state`
  MODIFY `sid` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `uid` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
