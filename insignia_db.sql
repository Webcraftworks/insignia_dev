-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 20, 2026 at 02:26 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `insignia_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `address_line` text NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `focus_keyword` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bulk_quotes`
--

CREATE TABLE `bulk_quotes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `contact_person` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `requirements` text NOT NULL,
  `quantity_estimate` int(10) UNSIGNED NOT NULL,
  `status` enum('pending','quoted','converted') NOT NULL DEFAULT 'pending',
  `quoted_price` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `seo_title`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'T Shart', 't-shart', NULL, NULL, NULL, '2026-08-20 03:50:57', '2026-08-20 03:50:57'),
(2, 'T-Shirts', 'tshirts', NULL, 'Custom T-Shirts | INSIGNIA Premium Merchandise', 'High-quality custom t-shirts with premium printing and personalization options.', '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(3, 'Hoodies', 'hoodies', NULL, 'Custom Hoodies | INSIGNIA Premium Apparel', 'Premium custom hoodies perfect for branding and personal expression.', '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(4, 'Sweatshirts', 'sweatshirts', NULL, 'Custom Sweatshirts | INSIGNIA Merchandise', 'Comfortable custom sweatshirts ideal for team uniforms and promotions.', '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(5, 'Mugs', 'mugs', NULL, 'Custom Mugs | INSIGNIA Drinkware', 'Personalized ceramic mugs perfect for gifts and office merchandise.', '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(6, 'Caps', 'caps', NULL, 'Custom Caps | INSIGNIA Headwear', 'Premium custom caps with embroidery and print options.', '2026-08-20 04:29:47', '2026-08-20 04:29:47');

-- --------------------------------------------------------

--
-- Table structure for table `designs`
--

CREATE TABLE `designs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `design_image_path` varchar(255) NOT NULL,
  `canvas_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`canvas_json`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `designs`
--

INSERT INTO `designs` (`id`, `user_id`, `design_image_path`, `canvas_json`, `created_at`, `updated_at`) VALUES
(1, 1, 'designs/6a86e11ccf3744.45648883.png', '\"{\\\"version\\\":\\\"6.9.0\\\",\\\"objects\\\":[{\\\"cropX\\\":0,\\\"cropY\\\":0,\\\"type\\\":\\\"Image\\\",\\\"version\\\":\\\"6.9.0\\\",\\\"originX\\\":\\\"center\\\",\\\"originY\\\":\\\"center\\\",\\\"left\\\":406,\\\"top\\\":266,\\\"width\\\":126,\\\"height\\\":117,\\\"fill\\\":\\\"rgb(0,0,0)\\\",\\\"stroke\\\":null,\\\"strokeWidth\\\":0,\\\"strokeDashArray\\\":null,\\\"strokeLineCap\\\":\\\"butt\\\",\\\"strokeDashOffset\\\":0,\\\"strokeLineJoin\\\":\\\"miter\\\",\\\"strokeUniform\\\":false,\\\"strokeMiterLimit\\\":4,\\\"scaleX\\\":1,\\\"scaleY\\\":1,\\\"angle\\\":0,\\\"flipX\\\":false,\\\"flipY\\\":false,\\\"opacity\\\":1,\\\"shadow\\\":null,\\\"visible\\\":true,\\\"backgroundColor\\\":\\\"\\\",\\\"fillRule\\\":\\\"nonzero\\\",\\\"paintFirst\\\":\\\"fill\\\",\\\"globalCompositeOperation\\\":\\\"source-over\\\",\\\"skewX\\\":0,\\\"skewY\\\":0,\\\"src\\\":\\\"data:image\\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAH4AAAB1CAYAAACI5FVLAAALUklEQVR4nO2de3AV1R3Hv5sQXvJsKRZMwaaAPDcJF0hKZVCxFLCDglAV6wYahAophE7\\/cPpHbf+qU1tEiIQGeW2ROlRGBx2sDA+xpQnJvUnu5sFDICDS8ggPJYRXwnbO7jqIieE+fmfv2bN8Zu6MmOzv3sn3992753vOnlVM08Rd\\/Ee7aA9Q0nP+AeDHhJ\\/hIIBsGLo\\/OlDV3gbwKGHFWjO8YSx34QGsAzADdIwBMAHADsiOqg0CMJ35h7Aq0yNqkmI45gPHpZTkwx8sIha9HsBGd4S3T8mvgpYpjhvkRdV6AJhNXPWvMPQrbjmeoQM4BzqYCxZDbp4HcA9hvRsACmI9ODbh7S5bBVpyoGo9ISOqxq6l8oirboKhn4r14FgdD6fbWNdRwdwwF3IyDUA\\/4ppL4zk4duHtbvs7aMlz3CEb+cT1dsHQjXgKxON4cLjI6+cMd+RB1dhwNepxNu+\\/e3zCG3olgN2gRbahXT5xvUMAtsVbJF7Hx\\/1d0wo\\/dFzifVTtPgAziasug6HfFEH4bU4XUrIEcpAXYzr6TZwHsIGiUPzC2923DLTMgKqlwsuoWmcA8zgENo0UhSgc\\/2WgcwF0MJcshLd5DsC3COuxofPrVMVohDf0y1Y30jLPcY33UDUeSeRmGPpJqmJUjucR6DC3aPAmPwEwhLgm6UU0nfB2N24GLYsd9\\/h9CLcHhl5OWZDS8TyGdoMBTIKXULWhjuMpoQ7KiIW3u\\/Jjnwc6i4nrHQHwHnFNcsfz6M6JjovER9W+7VzNCxfYuCH8VqdLKfHKXP08AJ0I610EsB4coBeeT6CjOW4SF1VL4TDnXgRDbwAHeDgeTpeybqWiI4D5EJuZAPoS1msCsAKc4CO83aVFxFUXOq4SlXziem\\/D0D8DJ3g5\\/stAp5mwHnPTzyAiqvYjAKMFHxq7JLyhnwDAbr7ww9Aun7jeXhh6GTjC0\\/E8unaU4y5xULX+zpo6z7idv\\/B21+6V3PV5AJIJ69UBeBec4e14Ht07Dap2P0RA1bo46+UpWc4jsEmE8Kx7jxHWS+YwXo4VdmdMd9DxBYA1cAH+wtvd+xpx1bmO2xKHqiU598JRshqGfgku4Ibj4XQx62YqmMvmILE8BmAgYb1mnoFNYoS3u3g1cdVFjusSRT5xvS0w9ONwCTf\\/cCuIA50BjuvcR9VGAHiEuCr1\\/IYgwtvdvEWSZdhLiOuVwNCL4SJunyqp5+ofhqqpcBNV6w1gltcCm8QKb+glVnd7O9D5JYAOhPXYmfAduEwiLo6ou3uW40L+qFp7AAs4BDZsClZ64Vl3U169Mve9AHd4BsC9hPUa3ApsEi+83d3LiasucNzIm3ziemtg6J8jASRqHPwGAMqEqrfjRn6o2ngAGYQVeSSaggtv6CzFW0tas1OnJWyXTl4v0A\\/h3oGhs5m4hJDI5It1O80sVN9UIOeFdOWnLz0EDiiB3DQAU0W\\/ScIbwtvdHv8wJmM08NRsoEtXIJDNZ2j34COLMDyD8lauMhg69ToFzzg+vq5v1w6Y\\/ATw6BQg2VkHMeCBqcr4\\/B\\/QfTxAGT2vG9IDuZj0ODCO7bzqfbcnXni760ujPq57T2BWLjAs\\/es\\/UTAyi3aqdERmLlLa21PAWQ8CU2faTRc7n3FYi+g5x0ff\\/WkDgefmAb2\\/2\\/rPR2T+wnIpAUrG7KQWjTRoqP3Vck8XTwU2IgrPtvG+8\\/pxRQHGjgemPQN0ZPdXfAPMnepImo0SBwx+At17tFzm1ec+4Nm5QK+oA8PLHKanPSp8JIFOh4624GMfshvgTmSO+ZWSMTv+BZCBNi4Wu3W3v26+z2aHI2YdDJ3yDiMPC2+z2nFDS75zr31qZ6f4SGEuHTD48Xg+kDLxxZFI7TeuzV9q3x6YPos1WiQlzUQGNmIKb7ugZaAzVLVd1SOGvY3jHdoFIjyenYEmTLZfbZ+NtsLQD0MQxBD+1goU+\\/EkSUnAhCnAlGlASoy3y6X2G6dMfDEQy6HK2IV9MHj401EdxFzP3M\\/OAoLMuXtDeEM\\/armCBTFPzwYyCW5Fi9X1maMXICkp+o5j3\\/fsDMW+\\/28nBEOn3ilEEuEZHTostb7P+36Ppt7g4U9Z7o0CJZDbEemj2GKL2GBX+uyKn135J2g9neeEN0uLPkbDpRBZQebazDHRbZQ4RP05OnXuFdf7sjE+G+uzMT\\/wXw67gcklvEWwmDbOTA\\/MVwK5EW1PoqTnKAhk0Wy7wtI9lvL1TS2AoV+HYIgn\\/MGazWi4RLaDo+XeIeqzEf1u\\/7QJ6NV7ONl737jRiPPnqHf8lFN4s2LdDVSUxvyQnVYJZC223HzH38umnXOvqVxv7lvFdpwWDuGEtwiHiiy3UMFc3D+tzac7Kg\\/\\/+gGkDZxM9p5saFq+j3qJmdzCWy6pqaTd5utOQ7uR1mQM3Zz70U+2mbuXUj+YUW7hLUL7WLxJ97zZtIGTLVe3gpI1vyeGZeSAkmCxUIGNZ4Q3P1p6CEcOvU9YUsHI7Nav2NXA80hJoXsY4NnTYfO93++CwAgrPBfXDEvPsdz9FZTMOe2QOSbPT24XXnjz\\/T98hDOn2JOuaEhJ6Wy5+6sMHDIdXbsRRYUAGi+fxoHqtyA4QgtvESqhDXTYXH3mnFtrp0YRD+HKSwvM8rXCBTbeE56553LD\\/8jqde2WikFDnmT\\/qUz6bRb6pGaT1W5quopwkPqZu\\/4U3nJPRSnZQ3huG9oFiJdj14Z1s6SQPdNdeIQX3oK5qKkppuekt0qf1Gxl5stPYtDQGaAkSPy1xBHFuT0o8gMiWfMWI219FuU3mwvjmi79Os3N15CcTHefe93hD8zfTZzi9t+MEa2G3nH8rUCHjmRC0XnMKnLGM8Kbu\\/9ygMWgEJH6M9U4fnQHPIRnhOcytKMiVPKqGd5AFy+7gKeEN7e+tAP1Z6ogEo2Xz6DWeBMew1PCCxmHVpatNMvXXoPH8J7w+6s2WS4Tgebma6gMFsKDeE54O9Apow10YqXW2GgWrxSjCWUX3iJcVmjFo4kmVCLcsmmphTeLC89iv7ExoR\\/i2JHt5s5XquFRPCm8EPFoSNChpezCm7v+XIu6w\\/9MyJufq9+PusMfwsN4VviEfseGij0X2Mgl\\/LEj21F\\/tsbV97zSWM+u5uFxPC285Tq3XV8ZLDRDa+imiBOEp4W3YFf3jY1nXXmvmzfZXT5iZAh+F94MrbnKYlNX3mx\\/1SazeOVpSIDnhbdgwjc3X\\/fdPIHfhbdi0\\/1VfGfIPq3bae74kwFJkEJ4V1bABL21wsY3wps7X6nitgrmwrlDwq7+8bvwXL+DQyXLvB7YyC08i3BZnErJ1SvnURPeAMmQSngugU44uMoMvkG3SYMgSCW8RW34b7hy5RxdYFMmRWAjvfBWnEp1\\/9qB6rfMvQVsuzLpkE54C7Z5EnOrj1fY+FJ48z+vn7IWZcbDieN7zO0vl0NSpBSeZGgXlCee9ZXwVrz66bHdMR184fwnOEq6\\/45wSCu8RShG15aXvGZWrqd5Jp6gyC08i1lZ3BoN165eRLV8gY2vhLdcG+2VeThUZAZXs6c8S43UwluwuJXFrpFw82YTKkpXwAdIL7wVt4ZDke0gfbBms\\/nvFXd+FJoESC+8BVsnF0mgE\\/L2TRLR4Avhzb0FJ6198Nvi5Im95od\\/DMIn+EL4iAKZoNyBjW+Ft+LXE8f3tPrDzy\\/W4fCBd+EjfCN8m64OlSyTPbDxt\\/Ashr144cht\\/+\\/6tS9QVdHyKZeS4yvhWw10jPLVfghsfC28RXXleiuWZZhmM8r3+SKwgd+Ft9wdDhVZ\\/zhUu8X81\\/Lj8CG+E96ionSFFc\\/6bAjXYgPcaF4ifZZ4XsgpyHPtvTgTy2eKevfqu8iBP0\\/1uMv\\/AZuHvoPVv7Q0AAAAAElFTkSuQmCC\\\",\\\"crossOrigin\\\":null,\\\"filters\\\":[]}],\\\"backgroundImage\\\":{\\\"cropX\\\":0,\\\"cropY\\\":0,\\\"type\\\":\\\"Image\\\",\\\"version\\\":\\\"6.9.0\\\",\\\"originX\\\":\\\"left\\\",\\\"originY\\\":\\\"top\\\",\\\"left\\\":200,\\\"top\\\":0,\\\"width\\\":940,\\\"height\\\":1410,\\\"fill\\\":\\\"rgb(0,0,0)\\\",\\\"stroke\\\":null,\\\"strokeWidth\\\":0,\\\"strokeDashArray\\\":null,\\\"strokeLineCap\\\":\\\"butt\\\",\\\"strokeDashOffset\\\":0,\\\"strokeLineJoin\\\":\\\"miter\\\",\\\"strokeUniform\\\":false,\\\"strokeMiterLimit\\\":4,\\\"scaleX\\\":0.4255,\\\"scaleY\\\":0.4255,\\\"angle\\\":0,\\\"flipX\\\":false,\\\"flipY\\\":false,\\\"opacity\\\":1,\\\"shadow\\\":null,\\\"visible\\\":true,\\\"backgroundColor\\\":\\\"\\\",\\\"fillRule\\\":\\\"nonzero\\\",\\\"paintFirst\\\":\\\"fill\\\",\\\"globalCompositeOperation\\\":\\\"source-over\\\",\\\"skewX\\\":0,\\\"skewY\\\":0,\\\"src\\\":\\\"http:\\/\\/127.0.0.1:8000\\/storage\\/products\\/images\\/nO6ZHgqWx0AUOCGbfIoJq2mQdxCCekDmKO6fwt2P.webp\\\",\\\"crossOrigin\\\":\\\"anonymous\\\",\\\"filters\\\":[]}}\"', '2026-08-20 05:42:28', '2026-08-20 05:42:28'),
(2, 1, 'designs/6a86e1b78aa7c7.61221426.png', '\"{\\\"version\\\":\\\"6.9.0\\\",\\\"objects\\\":[],\\\"backgroundImage\\\":{\\\"cropX\\\":0,\\\"cropY\\\":0,\\\"type\\\":\\\"Image\\\",\\\"version\\\":\\\"6.9.0\\\",\\\"originX\\\":\\\"left\\\",\\\"originY\\\":\\\"top\\\",\\\"left\\\":200,\\\"top\\\":0,\\\"width\\\":940,\\\"height\\\":1410,\\\"fill\\\":\\\"rgb(0,0,0)\\\",\\\"stroke\\\":null,\\\"strokeWidth\\\":0,\\\"strokeDashArray\\\":null,\\\"strokeLineCap\\\":\\\"butt\\\",\\\"strokeDashOffset\\\":0,\\\"strokeLineJoin\\\":\\\"miter\\\",\\\"strokeUniform\\\":false,\\\"strokeMiterLimit\\\":4,\\\"scaleX\\\":0.4255,\\\"scaleY\\\":0.4255,\\\"angle\\\":0,\\\"flipX\\\":false,\\\"flipY\\\":false,\\\"opacity\\\":1,\\\"shadow\\\":null,\\\"visible\\\":true,\\\"backgroundColor\\\":\\\"\\\",\\\"fillRule\\\":\\\"nonzero\\\",\\\"paintFirst\\\":\\\"fill\\\",\\\"globalCompositeOperation\\\":\\\"source-over\\\",\\\"skewX\\\":0,\\\"skewY\\\":0,\\\"src\\\":\\\"http:\\/\\/127.0.0.1:8000\\/storage\\/products\\/images\\/nO6ZHgqWx0AUOCGbfIoJq2mQdxCCekDmKO6fwt2P.webp\\\",\\\"crossOrigin\\\":\\\"anonymous\\\",\\\"filters\\\":[]}}\"', '2026-08-20 05:45:03', '2026-08-20 05:45:03');
INSERT INTO `designs` (`id`, `user_id`, `design_image_path`, `canvas_json`, `created_at`, `updated_at`) VALUES
(3, 1, 'designs/6a86f0f225a3c2.58342003.png', '\"{\\\"version\\\":\\\"6.9.0\\\",\\\"objects\\\":[{\\\"cropX\\\":0,\\\"cropY\\\":0,\\\"type\\\":\\\"Image\\\",\\\"version\\\":\\\"6.9.0\\\",\\\"originX\\\":\\\"center\\\",\\\"originY\\\":\\\"center\\\",\\\"left\\\":400,\\\"top\\\":300,\\\"width\\\":221,\\\"height\\\":295,\\\"fill\\\":\\\"rgb(0,0,0)\\\",\\\"stroke\\\":null,\\\"strokeWidth\\\":0,\\\"strokeDashArray\\\":null,\\\"strokeLineCap\\\":\\\"butt\\\",\\\"strokeDashOffset\\\":0,\\\"strokeLineJoin\\\":\\\"miter\\\",\\\"strokeUniform\\\":false,\\\"strokeMiterLimit\\\":4,\\\"scaleX\\\":0.8475,\\\"scaleY\\\":0.8475,\\\"angle\\\":0,\\\"flipX\\\":false,\\\"flipY\\\":false,\\\"opacity\\\":1,\\\"shadow\\\":null,\\\"visible\\\":true,\\\"backgroundColor\\\":\\\"\\\",\\\"fillRule\\\":\\\"nonzero\\\",\\\"paintFirst\\\":\\\"fill\\\",\\\"globalCompositeOperation\\\":\\\"source-over\\\",\\\"skewX\\\":0,\\\"skewY\\\":0,\\\"src\\\":\\\"data:image\\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAN0AAAEnCAYAAAAtukbRAAGOsklEQVR42ux9B5xdVbn9un36TDLJpBdSIfQEEkINBARpIqDS7AoqyFNUmqBP1Kci+lABCypVkF5CDR0S0oBU0kjvyWR6uf2e\\/1rfPufODeqfPPEh7\\/fLDYeZuXPnlL3319a3vm+HrrvuOu\\/JJ59EKBRCLpezr4lEAul0Gntee157Xv\\/cq1AooLy83L52dHSYXIXDYUyePBnR1atXY86cOfZBfSiZTO4ZsT2vPa9\\/4SsQvkwmg169eiEq66bXmDFjcMEFF5g0Sip17Hntee15\\/XOveDyO9vZ2lJWVIRKJ4Pbbb8eyZcvs52h3d7cJ2n777Ydrr712j6Ttee15\\/S+8Fi5c6K1ZswYVFRUI63+e55lU7nntee15\\/e9ZPuEkbW1tCEvgdOjNPa89rz2v\\/51XNpu1rwIpw3uGY89rz+uDfe0Ruj2vPa89Qrfntee1R+j2vPa89rz2CN2e157XHqHb89rz2vPaI3R7XnteH85X9J\\/5o\\/sfuMu78ZYbjEtWFR0DZMqR78ygd3kVYpEFRvDsqJmAdD6HREUaqXwHMmg3Dlo2H0I+F0UhXYaKWCW8bAGJSBSxUBdCXge\\/77QkYj7Wm1S0qNHR8vk8Cl5AxM4aj015xVwyjarqCnS3dZBVA1QkypDs6kA0GkW2Imb5x2w2g4jnkpPhvFckdXthp28K\\/Ixe+ZCjv3n+V\\/7ifQ2sR31WCEeRifaDWD9lVR0o5Haigdev7FiJw0fmcd7HR2DwoBQ\\/7KGx4zA8N7sTDzy9Fd3lvdFaVWmJ1PrejrzQ1ZlDWbwWhUwZwry3fKEJNdUZ5Lx1COULPEcCSNUilt+PkxpCLPy2PUe2EEPWC\\/N5E7wfIMc7y+vRIxnoJ4Sy7nlDBbvvkB7b4\\/hFQ0jz1mrjvVDI5mysY7EYKnhfnZ2dKMTySJRF0Jlqs7HNJ3lNaIyBslgcsXgOTduW4lff7MYBBxyAR16M4M6nNmJt2WCbx\\/LcAlTyFqIdR9h1m6tIzgilEAl1I8JbiRQqkEp6KOOa0vViFQl4kTDPW41cmnOfrUW0TM+UQ3emC9lwMyIVzIXxZ63LinS9jYM\\/zZzODMeNcx\\/O8P08suB1vDzCvFg8FDH7U8i7eQ+FYvzL\\/m6sokn7Gy+c5K94fq5prad8dx6Xf+NqfOK8z4Q+EKHTIpo1YxFHhj+kt\\/AGK1ENLg6kkcAmDGmoxIKls7lYOKkUIiTyNqD2Mqon\\/zDci1+ZkE+6aoYQOvluGuW8I9FBUyXXi0RYAZH3isZZk2wDG6MQZpNIUDgLnuOQVnJhpJmI7ORQxGIhW\\/6FjPvLmK4TcudL59z5Cv5Z88HFQkWpef9OhCYz1Ic3VclxWsfRpuB0A1PHAfvsM5LPEcM7K9bYwghXdppwzVu0BC382+5Iwr+foNqjjDfL9wqV\\/s21c8F0cDHAKRU+HNcGx4mMB\\/4+gXXQGbrt2cL8V8GvmiEuPCq5XKFr1+ctfW7PTRFXOOcnZL8q40LMc5Hm\\/RHTsjVB1fX5sTx58olwGd\\/y\\/FHNYmAvjXcVtmzZghdfXI\\/XX+ddV291E8y\\/TUjocjPtfF0RCV3O3Qf\\/PMQJiUUT6F3fYHzFTcu3IJfRWGgMKvi1N4oLSpIebeXRZUrETWx\\/3gJ\\/V8i5Sdfk8\\/6R52cKeYR4CsmQ3Wqh59mldEiV5C3W+Isv6c4Z9seIv+eyQ5Sn2rRp0wdn6TJtw3lXYSRiXOwxWqhsu92oTnbWBcA5Jxbwwq2bseANYHMHn50zr+HS2k\\/ZM+aRxE7kOBBZHtLAHAcuBKCzEOVz8U0OuA0WNUsuFHajEZVEZihwWtMxdNOKlVPzFXJpLtgQ9JdJP\\/OvuckGkpMIBCuqmgs3yBQ8mjW7m7AmmZ+NlAhb\\/n0Svr1ePGmSR3orLRutMN8bw\\/995izgkyeUoa58NbZvBgbU87MVvbGuO47n31yKLXz2irIKNNCCVPB223Ju3LxYkgLEgaxucYrLHoMfSNeZRo\\/k2viYGVq4tbQAbmEMGQKcdtq+VD5D8Kc7nsWqtR4qIlWgkuYaotXUw2oh+hYPpWpI8uTZJ6QaEfXSKOPlkqbb4hTcBOeLf0sLEgrFTUq9QoRj3A1y6jFyYBi\\/vPZM9K16EFWxLKozg\\/lkXKSxjNNwWXfZAuI9S9HT4eZnZF0GZ05JY+IBbRjZkMTquV1YupTro1veUxcavUZs4FBsbeI9ddptIMqjH5dKH+q5TZFt6KS8dPB3KV6HzpKvCtzXTKe7jRxHIsS15oUj9oY8FK3DXjaaGXpp9OJClQglYm5eU53IduXoPWSRSXsfnNBZbRClLJ2iyQ65k+R4w\\/uO0ySXo6GuARde2IAdp1KDpcvR2BLHkpWtWLpqBza2tFFtxhGvC6PXoHqEE2HsbG3ByhXbsXVzzsjX8UQFS4zSvoaKikPDFeAEJqwyiW6OpswDByeVoUtiutyzQYwHchP1rarXo6HsfKK7yWrqnJ5T639v6DzvfZo6VUiVw7RNhHc39eiROOXwWpxxTD1SW19AGxdLvwFOIazc1Ixf\\/PFJzHnH2ePuVDdkz7pzvrLV91nPadtI4C3AWQzefWW8CoP69cbwAUmM2xcYODSGgYNrrIzk6acX4r773uY88NH5t935NOLhaqQKufdYGWFzK6XKYmblctJ\\/dgsFm+8cAt8tZ4pOs5C3oR7UrxYjRzbg7bffRnwoKCxp80xsRDP+M2QCo+oFA95jbvhfv34Snl5oaWlBZ0UZjjmmHw8p2xpa1l7oLIth7c4cNu0Io7ON7m1HARGGKoPr29HQ0IDcoN5oac9gw8YdWLpsK5au2Mjv82jpdMo9RpcqlQ1buOH5lpfS5685ekupknpSKZ+g5C3ihDQiN5oW+IMTuorNCFVnbWEVcm4adPlBNaPQL94PLetb4VEtRqiRBvRrxpjRaRw1cQddiSxyKQ\\/lIbkr1XywbjTv7KIWou2bynngKbs4OS0tTVjLwWmjYueYY\\/Z8ZyG3cKHWcCE384E7OCZ53n0VvYA2fpahHiqrK9HeSfeBPlddJxcNl4DEMR6pRidVXc5EM1yi0fPOpaFfFkLGFkxg4EKF92fpYsk4qpNR7NPQhW9+uoCPTXgH9OrAcI5WDmjCMDSmDsD8lZX41X0vYMmGRrRxPMtqEkh1ZrEjVO\\/8nAgfNJmxqaqiFxBq7eRYZ9GnzOmPoYObcNpxTTh8AuMvWu\\/q2CDUVo7D9HwF7rhzBh6b1mThqdZTJs\\/FSaHOFNIW+5gPh1zRtQyXrPtCtuC75DkLExLhHichb5ITM8VbMPeMoxqLmSKLxwqYNHkgjm5owm9u2oED9z4Cg\\/YeieVd96KScxXr2BstXifPkERGLmVsu+8+RVw8ydUc5\\/0so1Hca31vjBowFlWJCBr6JFEf24DamnewYwfXAa97ID2HA0e6YYIzuhS8XqgI85wtO0xxYC8++OAC2o7MgzIIGadsROsph528PGUSazcXsGYjrePmNA0ARyTV43F3+94ZUQNkPHpV\\/GO5pVRBxCwKH5zQCcjIJ4tmr7iE3357Fe68cxXkDW9aBQyntpp4GF2FIdU0bhkkfHdfcUgylaQRq0JdXZ0BH4V41uKXSJm0Yh5DcwehuSNkoMrIcQySK+vwxkKagkQ91mxqotXMo8+gWoweewCaWjOYNWeelSctXLIY++y9P8pbU1i\\/bhNa6EckebPmsmqphAQs5HvcKCN8F4oGMRC692vpCvyX5b+zzhqBCRMStNzLUBV3HnI0rkcN4Y47puGBF6lE+HOnb3hSBA3M\\/On60sB5F5BWVlRicK++SLfvRIWXwqRDYzhp6gDsu08jqkIZc4ZyFMi5czdhxoubcO9OrrtmaWMnLFJSsioV9CI60t3uTdPupda9R+hkxGIxKqlUwT5y1lkHQAXPixd3IfDgS8dIayLiG19ZgHHjxtGV3YGZy2eidv0qHEE3d+HKBUhS4MKm+Dx3QQ8l89DztubhhRdW49XCalRB7iZw0uHA+ecB9dRHOxud0lE8WSg4haGIQffRlewiUCMvg56R3Fl+sLZ3JaroQqb4++6CBC+M+gFVGLVvFY6mUu7OJtDewWqb7hSyqXLs3NGF1Stb8OriDVi2UdaR4yC3Th5XPvfBo5dZIjpFV7yjmjIfMd98Z0cOzzzYiGGDqMnpRS5cDdCqY9IBHZi0bxxjh1L4Ik0uvo3R7sRaGUBLkwxAl45sA92YYeaK7Bd6gousjIPQjYYBrYxTWrHvxDzKa1qwkW7CmoHAhEPakOp+DTXUeIsZV\\/ern4NBJwH9+89BOkYhXdSKNxfwPlaksXKL01g5WRuBUJRBrifzNHkzttAt5vOcjguFut7XwO7FGGl0X2D8sHYivGnDVBoZ25URXNhCE72+MAh\\/fXUdo5x+YGjK31PYCG4kZNzok46pTOP0o4EFtPJdVNxfPj+JeHYbljGuOf544OBJY9GRDGPdjtFY39ULc1a0YtpLy7B4w3a6e\\/QAeJasFnIuYQon63vY6TSvE5alK\\/So84IPIBRYYElITK90vpGavYAK\\/r6WlvnwyaPQuOPtoosZo3nJykWN+p5DJl1Uvms3zMeYT\\/bFpAOBmzcLQ9uOlU8R6U70RXl2k\\/39esVQcR\\/d0pd0fxPaUH6n\\/dyUKnMXUixFF2hpWxrzX4piS9VBOGdqXwyvpDDmF5spKvDhUvzjtOa2wgXQFbxnGXR3W0SwaZuiHHcJJSF0VCYUtrSb+x8NlC0vFamTB0kVtk8ZNo7vovIAniEANIOX2tbRyjWSQJQui8ZLaO4HJnSKu4pwn+5WSpn\\/+tLGnX5iFp\\/9wscZvKaxcPHraN5IFC0qxDNjqGfCd4vyvmaVq7BwxVbMfXsrVq7n4PmabyKDmjPO4OIdXYu+ffsQIMmZVUxUEYXLr8Pw4XS3qssV9jJG4eeGewYJl3GSdJ0cF8UhhwzHIZMqsGZLEvNX7EALNVg60hc72qN48InFTjPm\\/x5Q6b1vS1dJ9Xz11Wegf++1VCLL6fZZqACFBnGavJ07d9rzRyQcwhX5g+FEXECHTmzANZ8fhWG11Th+6jYCaB2opz9VTqE8dkrWUi+bN2\\/GzDmduO8ZYPl2uT\\/uyPrxa9Yc6yjyvtV13\\/tpAd6Ily+JWUJO9mSBQv4\\/uWxSSPvuO4LucMTGvrEx79BfHrkgraJF7C++OE14Np+lRaRi2dKIa67pi+UPdmHRnBC2rO40YKt\\/gBQHVs4rjrj\\/bcm4C\\/Xt6rI1FuMzt3W34s77Z6KKbvsXTx2OOC8tVzQsIUs4a9cdjjhr1+XkOeqHaR7DBY\\/3qyruKK1VNpuyz2spC6fTV8+3svp71ZcqFKmpqWFs2Y7aWmB7hx9K5xXrFpwAf1BChwylJhXy4eEWmzA5QRvQiJc3Dca4bcNwbq9f4aCDCFCPj6Itk6PJL0d7vg9akkM5YYzrWDwrTVEzZgnGVW5CotLDYfsw3om6gdoiYaDFjFUkUUlkrq\\/nHOwmXmxIAwc5RgHqqkQy1oe5KuZWUsw3xfNojLwDjwu+rHs40SzaYKJ+EweFcchgZpEonVlvJ95h\\/DSJ87mA8dVcWo71bVnQllJQedG4cx3ivE8tvnTlerdK\\/LghmuplyyNR2WoC5JX5qyjd2wYzjmYM5gQ+9NkqjIg9zedNm3Vr6tDkxtGPuckuAgAPL9uOtREJvQ81UqlUFLoxgYjjbV\\/rxsj0PDPJI\\/gsGbrpXO\\/IVvbBtrIDMG9JHr+6aSY2bqtCa7raT1DkuAyYPpH7FvKxIsZt+UKVP2lpi9\\/isnlpCWKVU3yJTmeh9DfMZ9RxTFM8T7cXYXyZx\\/H1a+z2anf25mIn5M8Fa7nOQtJA4USu3sLCDq6DpCeNEsZqxkXzp3nY76s1uPWkRnR\\/BHjrbeA5WozpzBA0GyBRcOMWckeeaLYMX40v\\/FuE6dNzgtfO64RQ0R0zj6qZ\\/\\/\\/BtBzueIdYtTcWiZpNGEBAavyQfhg\\/ogxjBjVjEAU039aFMk85yUbLKIRo3fJEUBKxGrv\\/8poqrsskY7x6RKqGY8U6D03M98WZewzRdYrEjsCM1xdixqzXsY7emmq8cyF\\/HD2HDeS96AcodCUBgOWYzN1wWnoZI+A777wTE09tsV\\/0pmqr6ZdAU0sKT03fiHlvbDSARJZgxAjggEOBscOo3Q+lRqmqRZzQsixVoW+S+AFdpdYOZ\\/p7ucuW+xpp8cI2LJ7fhne2bzEtdCBz9BU8J9cMc2DAvHlvYtM6B7T0b+gBpmrohg4d3YDTBu2N6CubsXr7amxoKyYEHbDiWyChccUcjv9VikLJ3Rtv\\/qHFLl\\/8j4vR1aQIPoqaGBO6qWb2mjkcI0ZzAVJgY\\/RxWlstw2Eru6mpBb1qGzBjxo5S18E0vNDFM890hY4KjrIUulCNGttE0bE1h9mzd2Luslcxiy5zc5viQAlMtW+sQiXo8nvnGaXtc\\/LLgpyc58LHJJLF+a2rq0RzcxcOndTPEvXNzdht7T5vnofJx9MFZBjQi\\/MzeXI\\/jNh\\/P+xoXYMFG7fREiVpoWI8X7boNRHT5oIsOJuXL2ZOubg986SK9865XL58uWEB0cocsQReL7MGfTnGk\\/Zj2MH1NGEssP+ovjalba3K33ItEs1NdTtr19LSbjL91PM7sJ7uVjtlaSmFi9ODhpECtOZi\\/UYPO5p6vLKeqQrjnzRy78O9DOB33knBj8WzPqdMoNfsN9dg8ptRfOSAI3Ay4499Uu3oV7MaH\\/+4R3fPw7J1aTw5K4un6Ib8bpY71ejB7dh3WBx79+mgEFWh38henOhKdGxucMnTvi024dUcNLlXmYFkexxJlsfCt\\/HA8yn858sEZOiLh+KO+dKV6rK0Q5SRtjEImCEv89N\\/++4bJcNjMbZta6EQBMMQYbKWrglh5AJjmVRkrVu8Sff7Sv5hmoJw6aUX44QTTsBxp07GW\\/PfQrYlgqqyWoQ7dhgH4EgK\\/FknL8bSXAdqOCBlWbemTVkQKMrWhbCqJY+m9r7UwGTgYD0q03lqZ+DTjEe\\/cThdT8K0i5hrijXQinfti0cfXIv77t+A7RklEvrSKgt7a3HIZmyru4APxjp\\/MurMB9+r5KcNoJE14ecyobDPPKFtl3uWkRtGRJOOX5J\\/3BGnXxZvw16U54snhAxxHT9hO7a09ka7YvEI56MghkYzUVCLvnynMOELj3Nbf9M8HLdfU42ffsHDJ47IYWj3coJj2\\/H4JTRgjPNebKrFq+vC+POrLXaHHj2dVlrP1pCDSGOFlI1\\/JuTSUR3K35lv6wBX1V9Hc9UIt4l5EiZVIIRmvr9i4Tbcubwd1Q962HtwI047YwLGDIliNZXwPkMjGNKvl7nyNb3HorW9FXc89Q6azejW0Yr25foYhDWrulATmWfXLfg8B3kOeT+\\/3uOTFz5gS\\/eul9BTWTtploABMnPRTCxclMNALqjJB1ELTSIKNWYopo4chyNPH4bHXlmOex95BetokXRsW0tNTjfD1lDE97H95+qIOy1TkXLKObEXNRKt6Aie+yMfqcDQxo9i1hv86\\/btDl2FH3\\/whnJ+kK+faUTx1ltbigBUVOQYjwwXUasstioUDbln+XgjVVHg0hg3Zn989atfxbCRfZkfTOO73\\/0uA\\/W0HQ08T38ana9\\/fT\\/BBBaOJAoumBeCmPHTjjV1Nbj73ia0tEZ9tzCPg\\/ceh29+ZRjG9t6MzuZFltzN9q3GXQ\\/txKvPvUIl5ZayLEEHv\\/MCrDXqz2AJGLvbjkrBpUCVORDKmrEAIeQsDBUFQzh89KMf5VsPMN9HRbGlG+3CluSrRaK7xdjpSHfgD39YhyEcm9PGBAlH2uZBg3DY6P1QNqYOr+94EbOXNbrYUCasTL5qoceSlFptC9CypZG3xavOzvuIqO4\\/43K2G5l2uOmmN3EIc5f70at68cVGLF3QiHPO4TocO5BJb48eFvAqPfmmglsj3ekuG9Bcvmd95HdhR0WMLuZ90Oilib4CUwXcCmR1I\\/QtM1qkIbdA8lUJdFi+oxyriA6+OiuNmlk57FffjGMOWoFTD03hM2ND+NIPDjEoetqbLXiWVm91h5ucTDd99nAVMjHPraqwH\\/iHB9m1DyDz4uwjj8SKBfMw45luun33YgLdmCGk8lUNCGHOciZOCTBs2pB0vjhpZ+0aSXPw025y8\\/6EMjHjmINRxx+U5pQVobaNEJypoMs5ZvCJuO7K6zBsRF9j0Hzrsqvw7PTpBMpC1JF5HMGJ\\/dYXqQR6LQEJGMi0ip5F8EJxJePXTDn5k4xjlm+sxp0z2sgHYXzF0d+XAnnpMUtxXK+lTsHEBqK97VBc+xTw6OPPoq0r5ZL+TICnRaMI0d2uFBMl5QQtXULfMhS2zElUmUNf46nBLvj3Njmktsxfzd1anzHnQpsr7Z8o340anv4qKshxldPRpIQ6cz1LN4SczQwlff+V8xPJoUjK8E1A3F+hGebU4pTchTSE37iT4MVPz8E+\\/XcwknwOkZbN6BfdjCMZtn2FCO8BNNZzthTIxmGOtqO3OZL5RMhHNeMGWoSgoCqNtB8D5pgPDIVayXRJ2foohxNGyZzyt+20WimidoXsRjy1jIK1PozDDj0Ay2oX4YoHCzji6DzBuOF4acdWbDDeBZ8r+o7lErt0qZSjMTkB83pAqHDM7sejZSmE8h+spZPEOyJyweIf46vle6wc0umefFMmU4w7Njd1YtoLnZj1wlr0Z5w2aKiL7SZNGoojPjoa89Zvw9w3W7FgdhrNXVk3ihE4yNPv0alciU75wAMzjN\\/3la9MtFhrw4a1KO8fx\\/LN63HggUMRX9WOLsK87e1h3o7vB8tcmsbM+QvVxXIxL8a8bNgoaqY9ed1YVTnOPW08zj7ldJzy0csdbYlzPO3FZ3DLLbc4hozIsVxwn\\/70CDIh5Gq12b2JHxonPaqsusyQsAKzy90UlPnzN4GKHocefDqtYSVOGr0MR4xsIeNhPcm9BHfmbcH0Zx7D\\/csE28sahYw+mM70oI1eNvuPqELO5dgthoM+mndDS4Anr4MUO1n20aMryCyaQPf+BWQYJycYBwstLRN+VhrgvBfexmBW3mwymcdPf\\/oXfPnscoYQnG8u7A4ubOoinH\\/+3jjlU\\/vgoZmN+M19Cyl0cHBiNuPrEjm\\/UUcgL3lMWcKcj5pH4GLwIG3vyCQcN453pDzBsIJoJuPjuXMXQGQmffK117aTKbMdw4bXUNC6GSPmTP1I4GCUxqgJm5B6uaN5L+OTgHJ+IvEDtnSOiR5mPoPOEQPhLCc6HHbAQyTshNExHoxch\\/KYM1aSobaI72YUCDl1cXCXEhFY2onBrzXi1CPrcNRBQ3HCR\\/ug\\/owWJmIX46nZHhaucpMkTdtctsHu4YCJe2PfhhDemr0Mf7lrLj5DitAnjuqFfN8tZEEAzz69AeUMjAcIcWZCTkTfrIEFJP0STUVpioUuS4bPofghFKynQh2OmDAVt912jxN8mS8iesvXb8Z5X\\/gcXemssbx60cKfRes6sd9OGpd2I2wn+dF2EgEjZPLHU9VEbmPMKTFeraxHn3GbcfEJXFPlj1vuTjFjW4tguxG4640sLrx5o1t0slqWQyNhICY4PosA93DUsqjPron6zpU48Trc4ijqPt+CKQcZok8tgBGO6UTbQBUjb0KrOEfkjn9\\/eFUGXxrH+Lf+BcapvL3KUQRueuPVZWvRmqMbGO10Y9fl+7ZBvi+SKyG083Eqy40d5BHB2NqdxdYt9HZu8tCL6YfDx9XhiovZXjz5BpXmcsa9y3EOx+Q45vXER11Id28Gj9Wc83W0WcrceRVxBX4GIRpPMtRiHkyLF3fk3ZCPCGVZhUFrFAtvLnILuhxLzcASQbEFVasQem7b4GHtpiwaetEbSG839LSKrrOIG92OiWvSHQmFfMTCZzDBF7pQ7oO1dNKScbLQJXSWt\\/P1kOIpVyLjFe9Tmt8I6eGSCr6wzyuKhO0ZGncm8cijizD7uUWo5c8nHSlEsy8uu2wU1u5ox6yZKbz8VhvmEgqWFZ02bTlGXTACV111Npa9\\/gReezCFpWQQHEK+5\\/D93am3071MpXqUUnmYuZ5CRw\\/t5B8YCztI6JXbaxZbQRmtSzbZbV2wha4KRZAH9KUvDMG5U0fSrV5kwIRoa716G6vJGZ7OvHEgc8odqqyH60YpMoK5qK51yHk99U8LE90LFmx0M5J0YxmmtSxk0\\/YseX8Mg3AqiGV6MlwF+95yvFGR2v7\\/1sgS8mFfiH0KSG1lLY46qhEf+9hQMl\\/W2\\/1v3boVt966Chs2+3MX81Gz93i1c57CVUQnpYFCFoNYXq+9Pc+Yugn\\/+Z9PYBRTIZ86nSwtjkOU8XBvjtuo4QOwz0jmJ0+px+MztuCvM7eiZWfWybIl0TxnzRNBRYRPX7F15KDtQi5j38qhyfoeIB0SV1Ug70zzp8fhvBa609jeuN2CCvo6ZC91m9WMEu7O+ZUrf5Oz3R14+F8udD5qkzEXgNYuH2Q5w8VbSfhZ7jQZF\\/bccZ9jl+vtaEbkb6oUJZF245f3a2\\/WdjllOfs5fualRlwyphFfJvXnDB5N1IabiLQ\\/8zLwh1foXv55DeOCNoyobMDWMaNRMagBcze\\/jZkkwL7Jmr43W1c4+J\\/lJTnOghKpymaFqZVjMRG2qTjo06knoedzEAuutArDCWbcfuuveN\\/VdnPJsjBuuv13mL\\/oVXuMCn7mFPIdP3FYN9IrXzYlXNarCqkqoqZED+tZzyXhbK3rIPslCQKy6KD32YvnyXRWGB2rjdUary3fhq1d\\/THzVVZmvO0vajMiad5G2pR4wve2RJxOMO+W3SW0twjI3b8\\/CxkrW6qyBaa6MQloPuJb96yK6iq4qMpMCYTDnVaTJi7jsUM7cd25fNbu9Uy9VGDJziG45KotWJpUjB42WlUkFTOyb6C20oVCT9mLWdga+zbudTvqj39XBeKoDlytwlbOeeOGdry8Koe\\/vt4HNfQgxg3thckH1GDK8R7qK1ajT\\/U7uPicWpx2TDlTIw14ivS2vz6WsfwtafastXPlIzHzNzhcsWaTRSk7jV8kO4JjloarxZAf2m1Mn5DKz6hQ09J8TLkU\\/DIlreRsLOpQ2JzLD7q1nnPm5O+UQIWR\\/\\/eil\\/9z\\/qabK7FJ4tSCx3\\/kYCY5B6C9lbVT26jd0jvpCXRj8j4tNDQdaGWOqJ45nygZ55\\/61GgMPXoUHn\\/8ccYaTRYjPfziC+Z+aqiyFIDWNIoMj2KMQXMRpV+V45sSOCnfTMAe9xfO8FF9yGQ5BN\\/7xg+w\\/4ETwWwHyni+J599EldccYUzKFy8orqdeurBWLRoPsbzvvoMYX6xaTsFTvktasz2JHOENWgLNVueLkHZrWf82bWVzBIiKN2c2I1bN+Luu7diybYNfpmJXybh33PO9w4UwiUoeZF8wlDUSnIFk\\/n\\/\\/0YvIiAXKHSiLClO68gl3QUUG+tbX4srJziCKOKo+hAumCqFuMKlGOgi3HbbCuxMlkwYKV\\/5ZN6Pn97fS5UJMZntAqxkadmGbVjHyOHlGcDpVK7HHww8\\/zxjeyqiSce0cc6nYODILvznDW+gmRJSTmWZTBUM0VVYY+G+ikgoM+mc8IV0EdUU8BGxKK1gykkCp2cIGSHe88EkuGoDJVQDgOLvxMH\\/tsrxkFf4W4z6XTdU4WugELYbNSmfGeBnl7e636caqA2zGDW0Bd\\/75kR0bm9CqvVNTDl\\/FK0BBa11p1nCMNE3z6vBevrwO8nyXhvqjQGE7MePmofx44gc7lAJCOurmsO45p4CdsT6uYCG7PUCEVSP0pfzOosJ7rjAvU6\\/RCUrnNIxTDQJo\\/cZReFI4QfX\\/RLjhow2MYiwLm7+2pU454uX0D1J2OIr7yzg46f0RW7tfJxwAHNhPGdH8yZUMwfX0iVCMS0+LXAq2o2fThvMPvZrcfVlR2Av8iurqxeT3N3BKgsPAylVn\\/rqXmh\\/eB3mLezlCndlIaSJOut53grmGzeTOkeSrooSKS1SAC1CCkIurnZ+QlDzA4fyyttKtvDvRRinAkizgiKhereCoZ4J0ucSVDYVXFjHMfXy4280oE+t8pKNWNtYSWHdH398fhMeWrgJHaFBfo0b5428q6rkKB\\/N28bh7Orh4OaC\\/KDZFaKzFWZDuvgvKZeYnNtSj8wairM4L8O6OPYc4KeGmUu8MrMBiylob9eMxebVK9BFt\\/YgbxL+8POX6faegN9c\\/3Fccf3DeKeVyfUyVZc0EzhldOvF\\/KoghQIc38RmC8UlR7q1nI+ql1U54NcLhCpU4jZb6iXpfg6\\/h8DJqy1E\\/m9ZugzRID2n4j3VTNUx2PnLnzy8\\/Po7GEH5\\/BwTxSy3cy0HqBWjrOj89lXb0cKyjX79lmEKY74JrKUdUu32\\/TqS6YPDVszGxmWuxERrMN\\/eg\\/gZIyXv8nRRH\\/2qrqwmJO8E7uc\\/\\/zlrKAuIVXZTiPsUkdIQtd4vf\\/lL5MmVdLFJmIz\\/grUQGDymP+O1nVZ3Jg5nF1nqiXK3t19lVRmRyhRbW6y181x77UycRbDnP86tZ7zUxLiLLPf6MCaOnYjHZ7IlAM1bOatPO3PtRQqM6upi5DN+6UsXYO9x\\/ewet25tDeiu7\\/lKpVwmyyH6osQxRUBuZLoraQqI1YzcrSlsm1oodFWBg+LPZ595A489lgsoOEUys5RZCKF\\/UIH4P0W\\/AxaYbJEcv3zxrMoR7iBLZOrUo5hTYfKcroLu76qrnsMhH+uNK688DzNXLsX99yxAV3POrF3IYCUixElXa5lVG5BEQA3l+TNOyLTevMK7YjOvRPgK\\/yDn6eHf2yNFMV0omMx\\/8JGWeLKnD4I+Gt1qoEE029t0ciLejH59HEviv\\/64HBd\\/Y3+M\\/1x\\/3HzjNnjsBDF90wHG\\/Fiz5CZ8+pTR2Ntbic+fCNz7cgU2zO\\/GbxjXVQu4GuKRStaNi09bhMu\\/GkbThZvIbADeIVshY9XkcUchyuX8m0lS6LjQalkgST7aiCEH4Oabb8axJ0xw3RVi3Y5SVXA1IzuISL4xb77LT\\/GtGsqEODKDqRGn7DccTY3brNSku63CwCV4LdY6oQ7jsOKFZegIj+AVc9jRsR5vKhwc\\/ylsX7oQzUtm4vDDJ+K1thmYPmebU6SsTaymjVAPk3xZu4FS\\/QYMwX\\/+4AYKAysFMv1x2Tcu8WsA\\/XYJRdpWcDikpYKBV4YWIE0XXYspzvq+clpWkcaGVIgKRxbQwALOOZTvpd6265OVhXkbh+GauzdhK9sVdMn\\/Bk1NTc6tSXMYOm1tdkkCS2K5qM\\/xzIl2zXtrLF2sOXo9OZ8DGmq3PGmyOwAEyVlVUTTFLkrPp4Zj\\/LlTD8R5vRcSCHsNL1YMxm0PsdawawRayaLZ+WgzNs+5B6efPA5nfukofOO\\/X8MmkpdTqj80tKzV5m1AebWN3w6CUhJYL+osWD4RoOcVTuiEtAiTIMIatpLdBse5DW3pQer\\/QS+v0AfOvfwXvKZOHYrjjj0Gv\\/v9XfjBDxbjuusOwg9\\/eCx+cM299OUXYSEPLZLy5BJc9ZkIDj64HJHBF2DmjDewlTGANHRbXQs5iU3YNrcVX\\/8aeJ6zcOW1D5klDVvjgIKvnZ1WLWfCVPkyCfSkQ4\\/Gqaefz7YGNYz1fLqPwAHGTRVhBys\\/+vijWL5okVtcaef59aurIFtjIq3OAhZXOnkWaCIL2c62BjK0TeSXrSOJNqXEXswlWpXq+dGPboHkoI9tnzQXy+NOKdUlxIaAY4YUBPIwYU+NLY3\\/29\\/+lhULl2LVqlW2UOJKtqfa\\/v+eBBeSGEJpn6hd8JXkyEExfP6TEzF+ch1ybQsxKLbJtH95mbM+8+bNszxX1Fpb5IpIs8dYTjEyMviXxHTkq7NuzUml4ksXdzli8bRpC3E2AZ2JrLa48pJN9l4zOa2yZJdedBKG0I1\\/8rGnMZBUp5EjK7FleZfdfAP7U2RyG3Hi8cfhvBNOtj0X5y\\/aiF\\/dchPmzH\\/Fh20D+D3foxSirjtBYMHz\\/yRA8oEJ3T\\/q4xMRNV4PoMrgSNB3JGbdUQStJzIJzHygC6eyZumHF5yIP\\/7+WTx6zQIIq\\/jux+pw7WustWt1C\\/UhMtM3MV74yuePItiyGMvXvIXpS8pRRiJ11eC+2MjCw0WtXZj2gwh+9mW6nl8chAX3baarkXaYqpr2qBkPm2UIVO2zVx1jqU9hyjEnEpwoN4FLsp9BOYs2o4mMzUGeEH6KTPdvfPNig6hD2QEsHs3RDjXi0s8Cew9\\/Ga1N8rwGm3vcwGYnze0tqKZCJ9aDzax+eJSEbU8dqgppV7OmbEVhGGO3FEEfVilTQNO1Zbaot29Lmab1Qp2uWsHPuBw\\/ZTIu+NQJBHw6MXvGdHoIXKSp7l24SZGSr4EHIgWTlQYvqzYYvYJ1dKezNuxKQvTjDliERiavwkz55CK92UuEldwshGXhPZpbRxDWWE7Z8n0s3X\\/WwFQLByLhrcavNe0T+GOqvgga0fD+rZmA5zf2IQrIqJJ\\/W2qRadfawz5s32yuOfw6vUo2clo6K4mPLs7jk+ccjcp+c9DCsu4w6ylpjHD97OlMaxyFiiMOx+zFy9GvVzNOYopoyZIdOH3SOFxz8yIkWBKVJaNIbueoCZMwer\\/98dB9d+JPv\\/8te6a04GMnnoxVy9qwcsNK6+kSoYVN0mtQM7BsaCtdcYo345FIoaezW6m4FJ12L\\/F\\/q++lNG9LqoWL+mEigItooc5h8Snwk58sYEnQQcyHjSJxmQE5K6YPP3QyZpFG9v3vT8cbb7xBxrrIZeV0P7ZhNQc+Q4Gz+lMikjfeuJRdmjbjsMMGmvcgAVJSWQJnD8xzXnnllTjxuBONVZNQ1TbbI1RUJqzOzEXeOTLq27RJJpvQpPxcDQUuVgt2U+B99kfpdn5VVa5NnLX+47XELHmLtSxGxLEkZag40mkv7bthOWdNFEjxZH14zgu\\/dCFRutOLMY\\/ikUNJDqyursYf\\/\\/hHi20OP\\/xw5i4v202FGHKJSvpXkw8di8985uMYt3+VVacbP5XaXvGnVTXA1fqJGhUJepfIvXSoO+8h6sKdwr9uDUTUMcDvFKS5VgpOqKwsWltnCr\\/\\/44N4882NRYKTQKQN7xTwlz+\\/gr\\/85XXW7DVbhcmVV36CyvoUU361fCMWiZnABdZ9\\/Pix+Mn1P8bDDz+MT597PkaNGoVPfvKTGG1gmVKumR4L7NcGBrsRWz+gUE+dYfAPH3SzWc\\/Px5Ue734jFFZOpNsUZbXf\\/akiUkO6VT2XWw3zKfS3OSjk8uKav7Thiif\\/io\\/86CgcOLUKV9\\/wMtkDo1BGH6ymm4Wbo0N44tYBUFuWr9xUicvuH8y6MuYQKiksZN7rgLhydNjzjMWeeTaOeXM7zTvKyVUSiiKSDDVsmEyKfCt7aFJo49mQ6a5qVpgq56gCTET74Pa7n8Dkw47EHb\\/9M4KS63oyUELk8Z1EOHvI8CbLyTLVhp0Zumdl29GHMWpFjg2WQoPxwM6P4paFU7BWf5ujuU42EviLGz0xS9Svm4huM2OjDvUUoPq+6NNfwJtzXsRNv7seY8cerCZ5TD0kcMixJ2Ls+KNYvlKPp6c\\/h4su+jJjmY9i\\/ap1tBxsjsNnCOk52KhHvU+yDErT1NhpskRSaj7EYxDPfxYn4ZbzV+CQvo+wulrdSTzGw2xhSBZKP68LVSyfKmeMk67cDxs7NxCx5HCGfbjXEGQ+Rkc9f+rtZFBIVMRHHMT4Z2xTw2qDUw7pwiB+PzxXhkrL6LuybFXps1kCxYD9X2gAU1VEgMU9VT6nQGmLsHepwr4aYbFsPMSgopXKsD3u6ggJJzHsorJopxvRXWlHNxHit3dG8Rvmcz\\/zYxLda8aj\\/37H4quf\\/xK2rVD7wUryQBlnU1qlOzS3Rxx\\/DP5wz9248PJvYconDsP1t12HQ46e4CoN5RQkWL3CukwBLwUungTBsB\\/97MfYe\\/8xnLe0dTLLMpoNxeSKJq0X5ofK0uUKOQfFR4pNowyNU+syaXjri+LLaJIqdgbzM88885ppIMHJd931DBo3uxYLL774urVwOPtsLn5qYrMOLgts55JWCy7i+f+6fdaBat6CfdXFLND3io0aGxtNq+lnoaPiSsYM3cvjz3\\/+s\\/U07Ep3FeFtaeD6aD0rGg4pWjQdffrEHEZTDkPL7rtvE+Ovp60TVsBR1eczPv9UcV8\\/trqSddFz\\/\\/rXvzZ0dPDgwXjppZdo8X9gaGyC1u3cc8+1uOR1NoycNWsW84Kn0lp9BmvXrjUtXh4vd7mmfP5vZ9XX2P1YX3TaaQMZ\\/0TtOZqZ5NLHZXyrqnpAvMbGbjzyyBJMn77UrxnzG0D63xrFz3dks1qhhV27w33ucwezFvBM1IZr7bOaZ524qr7CBE+VDC5O9Pny7+4EVpJPjWP3NijNi84XUW3deq6Xu2we64lq\\/fSnPyWL5la7L42zWDUBh1L5x6FDhzJenGjWXmVgaoar95J+zlbn0d92sfz8r3\\/9K0vB9rXz6n15Hdls9t8b0\\/2jFyudbKA7QgnjG4UZuxQUoWeabNA\\/dULB+hiuXg+LPb543GQsXTgLV0\\/\\/M8497wDkH16MhSwiXEdtvW47iwm\\/24S7f\\/EFHD36eXzve61YzDW8SRzHSFsxuFQCeocPeAQhRFB0KYEKXCrB4ib0\\/DkajRYHWp\\/52c9+Zou8EM07Xm+2jvcXJa9mJ045dAuOHLaNCXnyK3r3whbW442oZWcuru9V+cmYNqcLdz2zgfGauJ6NxeSzFICuowkeNmyYTWgzK0KFmn7ta1+zz01nxcKXv\\/zlYkfr0046BCPJDO5bH8EN199C8sBk7LPfKNV1oLF1h6V5lexXelefN+57UOzFtTgs10SePXDdDxjDjSAzJjWcOT9yWrie45WD8famNN7esBrz123F\\/kf3xoplJ+CXf36ccU2FW\\/ieLDvZNgkHiHaz4l61d+WmX3pjG1srRhmj9w6tw5knZPG1U+eTK8uDXZc9tWaLuznZn7TGZeJwCs6XqGWD9QFTlzvJFsqG8sUJi9ELKJQCHlZQnLWUyi55YJLROzqSRu3SFG7mXDz7yqsYMXQvExIBQvfff7+FCEcffTRWrlxpCizYcVhjNnXqVFLPetv8aE3IhdchRZxOuzBg48aN5o5q3gSOqXt50Oz4Q7eXQVGz+WyGgqxTwRUi6qGeeabADlP70t8eZzcxbdosMkEO4s9leOihRWbxevdi4YzMB4VhG720X\\/\\/6z2YprrqK3VhqIj4KxlZwcfcYSnrCdauzBR4MrgZJQqXvDzzwQP79VTbIpRpLAidhu\\/7669\\/FtaOGZKQ\\/cdzetHLHWv5H7HgNep8+1WYVFi4EO3vNYtXDIrNAZczaBpOrCQ1ig7Fjx+K\\/\\/uu\\/aHUG4sc\\/\\/jGtw+fsnqSJP\\/\\/5zzNG3W7X1r1LE+vrkiVLLI695pprrMPyrNmzrIrbxpguk1znBAtsrQ9KSCR0F2\\/U00W67OtnsYq+D8e61bq0vfTSClZibGCN2wuMfWfQQmxl\\/xkx7pup0e9zWpgsGj3ULnFLyDWr7iGeOfpHjit+kDFzDmRurQZKZXrBYuTQjh3X3wqSp07tV+zEVqrqdZ6sgrogUIyE\\/E5hu1GrR4GL+PWbmi5ZsIULFzMGfNO8CwmYGE433ngjLr74YrNUmjNZPK0\\/q7PkV1k5ATN77703\\/vu\\/\\/9u8jU9\\/+tMWp+uz6mXz4osvshrifHZ1m2Dr5P0I3P+qpUslmPAltH4YUUF6QXijRbQ\\/Elczg9xiJGPgxt+9jfv\\/ezDu5Tzf\\/wLwyLQF+Mn3z2Iw\\/yTemXMfrr+oAt+5aSdIPmCddCXu4OIe+XIjK9DPxVe\\/9Ab+++7XsXxnT0dn81a66rjwyBQv7CwKnayM9dvn96NHj7YmO1rcAYCgQdTvf\\/WrX7k+\\/SJt+4XKXmWzuTDnj2nBhIEdSO0k14L1ZW0EP2r71FHGh+PluevwyxnDqMnVHUt0B9a8+ZZTgq3rSOAkOMcee6wtkOPZ0kspD0stUbhuv\\/12PPHEE+aWqhVBLXv+7zNiIu646w4cPfkU7LfvZHu8FONQFdx6xnDnEU8bViO+rxpnqdOa6vS+dHkeE6ZOwwtvTcINf52DrS1l6FtJZRVZzQXIWG\\/kBKxPV+DRB2aTGJL2y6e6EG1bi1jIsTgi9FLK0pVuPquZmaN5UvlaL3bRGl\\/ejtGktV3zdRWIrsOGTd0QF53JNvqtFRjS0Y1fnT4Kh1TNIMm7E5cx6\\/LaOjL7ebqtBKFawv0sBFEsqNhbdDulx3eU5\\/yG0wkf0En7qOzfWguVRuat6wu7wxjDJIqNTTtx821\\/xtXf\\/jZOOukkE8LZs2ebR3H11VebkGk9aA5Km8UGHs\\/48ePNUnZ2dhbnRoKnudH5FixYYJ8NQpYPXZ7OY\\/J57L5jcMrpR+GeOU9ixptsdU1\\/RQieujWpZOXnP9\\/ECuwRrEJL49kXNuMb33gIN\\/\\/iCOw7ciNdgg10ucZjxsydeHuRQzv\\/dNtGPPfcr7GesrAl6XMVwygCHsUBzEeK3weuggRr5MiRrisZBcGQqbDbG2HatGl49NFH7ecgRtKcJPMuXhs8uMx+F1M7d3alqmD7qebmVrb7L\\/NDTM9P9OVt9Xtk5ErgNGmK1\\/7yl7+YmyKBPv30031t3WExgpSA8oY6FFfINRozWnFEb7vfj33sY6QCMo9FyVLlQ1cJdGoC56OdMtyD6M594sxjiHK+QguXwc9ueg1d3dJJTHZ0NRqTv5G9AFetfYVjTsBGfRytaaQhStZByVrFFFwlSdiPmVO5Lhtf6akDxzTgY0eMRwPZQUOGzCeK2IYqPkOh4FpDsPc5368yayG9ovDysssmYhLblnYMqsOt97xOxLrHy0jwgqkgLt3NFFlleZwlU5keC0+ystV3chB2bttmCO9FF11ENs+XsNdee5nHoHynPiO3Xu79smXLjMmktaC5Cjam0fzcfffdpgCDtSMLKCxAvNw1a9YYJvChcy\\/l\\/5dRK9771krcMfM53HNhbzz8ZeCo3mswhCwHds0g6XcMnlxRgxvubsBtlx6Nb7HP4zbO7UXXzER7cgimHHEYhnS+hROHbEBnOZOkiS4sro\\/iybZavMNuX543xhq3mlrmHJbnq6k5mUDPuDhHQqJBk0bTwt6HHYvkXsrCyL0I3Ev56gIzZPECUCXBqMNLVrvFSMBhHHfXqWSPj3XZKiR7jSMrP41BFMpFLUPxgEqIxEMMqeOSNrJoL2pJgSYPPPCAaU9Nro5AqEuD8uA93ZdikP596\\/H2W8utRcSY0SNIXA6btlcz1L3Y3mHCYZNxzJSj6fLsjYGDYoZMqA3dJ884DFOOOgw\\/\\/+3R+P715dhIjmtzuC8aKxrRXtGO9bmRWNZZhy0UtKQlTKNOKrR7D3c\\/Gs7otS5Xad3BCnL\\/+Fw5Wq9IchArDAbhADbt+fjHO3DSQc\\/grAPns0sYXdlmtWsfinnM3Zen+nI3nn6YOLgTBza8wq5vfCaOX6+KuTj38Lm4pP9LePTETuw7qpnUvmYS1OvQ5DmmpuK8qgyVoDa4sKoE3gdnQiOUCfql+BQ4CVw8UmYxbpjMoyx7YxbyfgNdPpPGUWDKpZdeaiGJUi1ScpoLeRuyWI899pilEYK2koHnIyF98MEHmb75VDHu1+8kqPpexccfyv3pCl7P9gEvvLCB6ORS7L\\/\\/SFx++fEYO7LMaU8vZbHDU9Nn45577sVnP3sCLdsENgwC\\/euZxsY4\\/fQ+1PaOqWB2Oe3yaPL9xd4IWmCH6RMJWMgZ4B4qopVa+NJa0nRvvfWWxYoBuBIIwAsvvIBXX33VJkqDL+HL+f\\/YPtmAGcnE+lUZfnad\\/T7vvBnLMep+i\\/GrTzPSuWS1fvjDH5qgCwn7G9YIzxMgpvp84OYG9yfLuM+4vYr9WnRNTfiUKVOMh6l+LXKHpET0+wMPrKaFGUJv4Wd47IlXLa62X8iC+ZStJvI+FXMWqYc+DMtKH\\/u503ZPijiDzcqGGJuEiKGj15CGIbynfuYh1NVVFRu0Jiph7pjCaF1TcdrkyfV+NQHdyTWweE9GI82k\\/F6c0G9960icfPLe6MP4NuzHv2EfCd1t\\/q7f\\/TqoGEDQR4XjqDHUoTkXCiyU+LXXXrN5UOz+hz\\/8we5ZayMA3DT+VgvKMRvEYFUu\\/3nnnVcEVvQZ7ZMQxNQfOqGr9o90YShdh6G44gl2akpGaOmex6UTUhg9bBUOGrUBR01oQwM\\/+EPG8Tfd8xwuOa0FPyOgt4zC9MUb1uCR2UfhkdeH0f+POOKc5QHJXA9tN4QwTt+\\/kkc9e2lo86Tu6kZ0Ve8oltZfeOGFBmUroS2BikQiu7QC1yDfd999RWQzSI7mSQeOQNWlHvpwUe2sPRVPsE\\/m66x86a7qhXBvLVDW\\/XmsEgi7aoo4eZdoEZ+rws6lRLOa+2gSg\\/it2KzXX2DWjty\\/p2DBGZBDa1lZL94k+1yF1cuyky5eO448ahI++YlzyB5pYHX86xgz8nDGNoOt3cTWdVW49jsPYNtGWV7mnOQXk8Ufaueq71TzjxpDCbsK28x6WOuFnNpgMMZtHUTXbBDzn13YFmu3VuZR1s+lqug11LAekN7JR+oXYfCW7Ri6gywOdmDmkNuuQvwl+5EOQCuVT39it5P6d+L4vdjJm0qnsW4y7lpVhctfYjV\\/9CyjuiGxHZ+IzsLdp6zGm1ctxb0XbMN\\/TDGHAh315IzGs4Z9w5owFWwvQS9ihfuOl2pV72EjjoUNx836zRyyLqj1elIZgSApthMSGcRizz\\/\\/vK0JKSkpZM17KZIdzMnJJ59cDE3kmchrOuKII3ZBxj9UjJR4tOcy69cLFl9pWvG449QafD9qjQiRojOYAjgBn\\/o4y3bWaoeXNbRuoygsEyC3+Wc\\/ewTPz1jvFqJ1ndnNYNUfQLl3GvRSYQtgeS1+acKXX365R9h8N8+1peOyrQ7as+QgCqZyW84aOiOivdeifoPcIivfB2+O4TYzYkj8Pe2t6wQxZYCGBfds91rSLz9gQajwdfSI0XQ\\/jzCLN2fOHNxwww0W5wnZVB1itgR0CDiEMcY70YjtzkeXLG4x0HszhvzF4T\\/XQfsOMhBi1KgYLWqDj\\/65PidCjdexnduStwNO7VTeX8hVdPCZhBRzmGidH+L4JWgpHHsniPk+8pEYPZAj8L2rP4qBQxKGYgac2aDKP1zu5ifKjWne51YC9pLFU5+bIFcaCJGsnzwgzYtiP+X\\/AuGVtRMSKldVAvjPdgH\\/XxO6FsLD2yLqQ8fKxNg6tiMYgF\\/fMxKfvGsY3up9An567BLc+NE81j73KFa98RyOOKkvLrhiBHtHVqN5Uw7LV7BXMlkZy9hBeD2tTlT7vbHCOZEaiaoUm6Bor4Fwl3Wx0pHxDzDm0hFoIYEYpSX3nucVD73ku8tXD4Qt+FoIuSR7OXNMQzjvP54dw120INvVcLWJbJpCXyxgi7elc9mKgXvE5XOO91hHhkW84NAt0dkCYS9NTwRKIBD+QOCDz5grGqlGkBXj5nS09GHz2a1Cg\\/8bM3ogfvHzG0g5q7TWPJ7yayF2vbZ8GJVEGWsb4t3s+aF92zhu3Cyy0moDmGeqKFgPGB2EI3g08gzqx0AfMFtDAKWGVWmqM2RfFT7vPmRLffXczWyDMhtj+2S54y4RaRWCctuqTlr81aTv3Xh\\/LdS9Zgydg5MOmsk4azD3cGBcv\\/E1nDWQuS66BV1En2fy73KjyrFtew7PPdKCaMskGr7JSPSbiWPGP437zknjjk\\/EsVc5OzTTlygPZVwLc7V9YMIwl1aRablVQOaLyIvyeLn\\/ESoowZKbqHlaT4vw7LPPFhWBo52lbV0o9HAt76M+iWOGpXzk+n\\/ohM4WLrVDxE\\/NKI5QhfAzz6xn\\/PacWQp1ATvjjL6W63n66TVmNebP78C9967jIMxyWr\\/M5dtU+Ky7jdlmGNnd2llIL+VqAiHTe\\/qqxR6wRIRKlbp5gTAoB6U6L2lzx3yfZu0A1ANF6KfcDXosaO1s3SW3lM6mi3k\\/JV4DKxe4lKXsEd1LIJRBPlFfi4G64hKfPqKOzGr6FLQFkXwqntPiqOIWwWKA6CiPlVu9oJSA5\\/bKsLvT+OvQbaRSuxEv+a2NxhCp\\/PSnT6HyShC0UZzpSAW6rsZB\\/UpX0OUWsqemr0J85bZpwcoVq6528eHJJx+HEayJeuUV9V1JmrutOO\\/55+fQu1nqeLa18iTiZimnTBmHhr4h12Eg\\/O6WA+HdaEDu7XKUcikDy6WXABWxUZ588sniugn4qBrfwB3VV\\/3NbbfdZvGe3E4J34crZeD7lvl01jyEZMEhegP4NqtlkNw0AFdcdCr6p5dgb66Mxu6+mHY32e796qF9I7OFFYZJpPObHL3dp\\/p1RjbbwIcKlb6eS5uuS8ElYCvSm4O2jrbwFfgGAx1MRvC9CMRBQjrIveiraTB2k7LODPzfZvWy16oQP5B8u0yGTPhFTOI\\/vJlvVdryzPspn3yq2wcQcub2BcIv4Sq9dmkOUZ8RfC1XRi0hJKxeLua4BD6RP+T3e4x6AVmYfTST3POPebq25Hb3O1aKt4q6FurZfjateEfvZ1zeqYKM7Y4WVZe3Wj1YFJW+9u1SS12WIqWLFTDqZH\\/T6Y0YUzWbTb+qUDM6zooEbrkc7bBGSXVVe+O+Revxq8fVmXmAieqq1q3YzuLhiYkuA5SStNDZ\\/n0wumEh9qXi\\/Ou9\\/bFy43j8\\/rKncMJnuBYeqsZ3frsT\\/V7tbxS3Ewf\\/geP7Ms4\\/qi9kkNn607YR4+ZD5OMSSeSutbnubr8fT75Iavb+h8WmmgspOSkLCb2UwBe+8AXzTgJig1I4ChFmzpzpukKTOLCCGkYKVADL39Dv\\/u2Wzu\\/2FeyGEpTnVrN+ZMrkoXj1ja1khtxqPMJJbP0szbhw9WZaj0XFvZyN66f\\/tCNLorRXR3S3dovV4AUJ0FKXUl+lteReSPACTabP2+YYEtLwLtvvuWvyYfRxpRj096VVZblcz2fFENFLz2E7ffrCpq\\/hEi0dUMR0LlHAHnroIbNycmNcd+qe3WQyah2YzjrL5zNdPvvZzxo4IOVSzpgn5TeDMm\\/V7+8ZsURwnjB4LRfRBHSwfUU49t71cNoB6\\/CD9zYwKLDISijn\\/A1Yha4raTx3bpK0OBT7VIq+aGPKott5r4HooIuT3nmnyaauhW0kxCPlfxD55cQTT+R2VBXctWkbfvOb3zDGVp\\/SbmOITGY5yXnnDLJKED9dRrQ6VeSE\\/tPlaP5EadwDi6d5+d3vfmfPGPxe60GpJM2hsAHtuQfrmfmafT9CrtqHSugyXVZHVpGpZXVADdTDagC5RCnuUT7lvHp8kd291tP4ffOObbhr9Xa80NaI1VzXO7ljyvpks9rH8Oi2HJx68FR2kH+eq3U1TNoNkyibjrjtRJPzN3pvdT3nPRQXeDFGK\\/RsbRQIgZLQErwgpgq+WurAb57VonITmTi1Fua16Rlh+ZZWHDlpLa78JmH6Q7ni4pvd9lRkvquWrItFgIoNZGU1ce9GJ4OEq2I3aVixJcSasK3AuJqV5lAI5\\/mdyULs5BUnwyeRYKpEG2uziv33N\\/+ae7q\\/ydq9SnM1k6mos27a9DKnjl2kSWXJMOG996k5ENdd8yxu+\\/MbtHQjKbhh1weYXa67o13oZnycUgWAvRmzercx7J1y3XcyGJBZyy27mrlnAxstsYJiCOeQjbewcfURuPmpIbjnTVHH+jE\\/mrKYkaEaHm+cjEsXTsWx7FJ90Qt1uOjWY\\/DoUwfjyQcrsL2uH9YS2LmR1QFvtw0ioPocJhzXbZZ13qYkTrwJ+OyDw7Bz9cuYOmITzjxqME7hxqIN4ozaRuuk2UXjxU5dQWGLyyv6LeUQe0+BM6vPsQ\\/yc1IMit8kUMH8SPlpo9Gf\\/OQnpuT6kjOn+VQqK\\/j7D5ml0\\/yHrIJbFkugRBehfqU4pk+fbzzGG26YQE5bH2r4twy5lFuU1ZY+oRLaT6gHjgtip9D\\/4LZLAQwNcIAYSsCefvrpXdBOCUFQeRDUtO2yIw4FWCCGBFXnnTKlL+OQaNH1K5oZCnVAIwo4n0F6IhBq1wOz0nh+ygdpMt95551isrY0Ri94heIFUrzHLbRu99xzD4t0u60xajyRwC5b2vjWVOk5Cb7oS2K2qK2EeIbYjVzYlCl1Nha2rtpgLu\\/zz68lRS1vRPX58+e7cVLbdQFRam1OIEd67dZbn8FvbnwGXX46a9abs8hGmo\\/GTuvlTnpgHckCbHX+6mYbl2OO6YOLv3wMhg9zjsxrr61nF4G0xfgzZ85hx4CDCO0770blN6l08n0vTz2b7Q7FCwZrRK7mV77yFXP1gxyv5kUJ9l\\/84hdGBZNllLAFHtEHJnQZ9nEs9mcsIcZFrMarxg6hYB67G6tiOEvmpPovpngIXn5+GrXhtJe5Kf1hGDhgf7RuV86bvRiJOkZJ8Iuk2XXYIPtwUfA6YtxyKtpi+7\\/FhMClquzIkJaVkS8Udmim2hOkQ0GDmzrLw7zb99aASXAEjgT8yCCFEAhcsFNrJZFTlURG1AeRCKB698ej+zFl2IUO7lY6lVsS95JiVOIuxv2uuSCqCy7ZrQRskPwudSsl4KIRncOdLCQ8gfXVfYj8bO4l3LbDVmiaclw0j5vhRRN1uOueR\\/DmwiX+VgxM6mp3VXWxUoGsFiTBnDxbRHzz6p\\/hxVnTcfUPP88+MiSPs+P02OF1LpelgUq5GhuF33HWP5Kgh96svZswKoLLJ7Wib\\/cqbCf\\/sqNqLJ7fVofr2ePlRwsimBY+GbduH4t7F3Wgsptdy\\/Lsp1LejZ0VO2z7yUywUbdVm3eq0Ao7eKkdWjPJNnhNW7F0TT+WHY3CXs3sita4E1cc9wpm\\/oxW7nBYlPkwH2P8d3NYmh\\/PXX3b8PnDc7iWtYw16UYWs\\/J5q9L2QUZatuOO5zEOZqa2hmBSvdeTZwsUbamLH7CRSrmXgTspipcsXuAVBVQ+xXtf\\/\\/rXLf0RxOIfuuT4e71ms136HXfcwRqul2yjj559OP81bZdCfjWDqD+lCGFA6wliuUAgAwRzl0RVyf2ES2K8wL2wjmI0JzWxsAvqfI0Z\\/I3iVNV2KZ\\/mdgftKvaUlOZUUj6IMwPBd8yO8l3Y8PrZxXmuxuu55557z+fvT9RWpIDhQ4cb2qYFpudWnGk7EQWtrH0kNAAFXWwa8t9z9WbPPruCvMWFzM\\/1svt64IGnjImzk\\/ufywtIyC316f67mzB+ffZ20rBW0Zp1ci84quYut+nqRRdNwcVfO4Soc5XFfPKCNN7HH3+0bf64\\/96VLr6LO7+yUFLYF1GLhXc1oA4Q69K4Xs9w8MEHF91IfUbjE1QhKH+nsdc8SWkGFk2VIeJzirz+gTNSarqrkSA\\/LsEuT1H1GPHKbdebgvUebrfDWkcx9ugyT7\\/SNuPVoU4gLUQpnttRiWun98ZdC2LYqJCpWnmlTuT9Q1YzKkZeNtyzu47foDhrObmws4SFaM++bHnXZi\\/kx3SyZoGABGmCwJLJtSgFV0pdhVDQXsHY9lk7gvbcXfw6d3kTNjcPYYev4Xjs+ZXYoaYhanvMvv3CUDIlKQsx2wWBy23Re3JpxfmT0JVqS7ksSqQLMQvu0RXLZos8ziAGVG3Xewodt4wePWIvs5iV5WV+K\\/UMXcMlbidREzIHtIT9pky2J7n2q4uz49oatSHvjYfmlOFmsonOPasvPsYmmXMaB2INK8O7bEA6bfeElPJkybR78Ijb0cdcBR3wqyGENqsLMJk1YP\\/Pdn5sJrmabxbkvVajO+OK0UeGVuPCic145doqnLe\\/Y\\/3d9lQXzrx2BdaXfQ5j9uuDBtErW\\/wSPHV5Esk3QkQ10mbr0PsHG94Ecy0BE3FZbCXFcxKslJ9HkcsvcO873\\/lO0RIGxa36rOI7kag\\/lDSw3Yq33I6M\\/sbR79qY9F9R5VCSnwvcOw2w3nu3a1GqDUuh52IOzutxozfRHXrrrY3OHdlQcuucONXphkPuPAJTguuLfCtB04QK9VPvkyC+DCZWCJmSrhK2wCoHxbfBghB96ZlnnnnPZ1cs9+66LwmtLGnOp3QICc2XlKgoNFQceNppp1GwK2nNmuiCbyOUP8hyWU888RbjzvVIt6UMUSztd\\/M\\/nbyorysVHzoWiAuHFcdpTKRkvva1A7HP2H62Q+2GDdtth18p0UmTomYFdzmZ73oEXkZpDP1upSroX+VTiqFl7UpdTXlG+qxCA3UQ17zoXvSZsPXTzO7CbvrAhC7NJKt6LaXFQ2cPwxx7Cnrky3nlBUeg41FNrmS17d7YZUc+xq2IetorcYTVTIgHCzHL2JOxoo2UIO3LROZtIe\\/2iNM\\/IVba0N02hSm4rZM8a30tjSmL6uKfqDpSqYsTYx8dWqxil2uxlMZTgdupgZdlCdyNYIG\\/e8MIz\\/oOZ1y3Wm5vnCdlvoXnv\\/MRuj7T+whj4AY7ZY48wrgoIxct5rRp4E5KgDRxyvfIrZFAKPEauJTSoLqmqFRaVIFLrHvVoghcYIEXSsruTllJLfeXTkScuxX2N91obWpGCw\\/ba4D0\\/5DaoKmUnIc6MHRqByEO607ubrKpogavkkv5H98Yg3HDjsaF32\\/GLdO1IQORUe7bnci4DF+qmp25a5qsD06NXFPGs67hoWPTFOwQzaDLDuuBmSFzhoO0nTfyl9ncoWfHWLRVDYOM5fDaPBqaV2FQdi3GFZbi8tPp+vHcbbEBWJ+qw7NvJlE36nCSpseyzwvjNW7kEqLQ6jPaeq+lgiFFAn\\/jwXjF7bpdc92zzjrLvldxq5SjLJ3Wg14BqUHuuZgqgZv57lKx\\/3uWrgTxC\\/Zes7ycv63y+31JsLSYg4EM+mMEA6eBVyVwKXvlb9Co8LtizBJAZgO7jN9+x+vmPKXUwFG\\/o+Wz\\/RNyLm4LErASfmlMJVZ1T6pEVvuAwG3U5Os+pfGFXga8vqDHRwDGKMVhO4HuRtxkfxd1IJHiLVk0oXJCPLUPgPZwsN79JakUKXsNvahOqio\\/++zRdg833HCvddrK++0gdO4ylPW0U\\/fwd72G9wi6OVYRY6U8\\/fRi36KEigGZ2jC0tmaN7znhIJEN2IzW7x96zz2v2v3YnoO+oSv24szveh\\/vZgIF1kpFxDfddJMhkrJoQniD6gEJ4f7771+svZMCDertgjn5wIWuq6zTqoxVtWyOuKwMNV9FshK1JOPpUN+kjkgwgm4fNX0VVUj9U+q6yomOVaIhF9VOzzSOKUPPXEAU9XcG7S6RTTW1IUJY6OcOaxft0FPXoaDS16x+0xsOuICMbaq7eRflKhi4s9npKGjrUNzwL6BsWS9HLnCkXH8OBYs5x33JsdtWJ\\/ka26TN4\\/W295t1Tk2zF0rEgROlLRo0sUp+K5Et91IWS\\/QzXUeLTSwIlQBpIWji9V6pa6yXUE2VpARUMbxnkWeF2+6gUHB9RtjjMkPf96wzPo4jWLg5auw+qLC9uqLW59FR2GC9H5eu2Iof\\/JbQ\\/\\/2D8JPfbcEMMnKaYwSeiFpPZEu2m75MMl6fGjSzkNQv7zb3htQHhrZlfCtmzEgdLqKLWE2xjpAXcwfTCxkWxyk0u5eJ8vtns\\/dnYj\\/GyRWWWO\\/ibfeuUoz3Kq4h0b+ee5zn8ltZBF1DT6I33uFW2TLg2qi3ggnNMr+G3O4nhn\\/oWmo8tS60UafmRp6H6utU4Kp5MIXKlhZyPSVsmiclzQPFF6QZ\\/k9aOtu+qUQtiZBU5FTGYv+Sa2gBi8waaLwgPRD8LNAiILhKCEspW3+jsePxXWIINYxVXqqT9Kp4tKcbWaHQ49bo7xWjiXGj\\/htydVViIv6eCiWDxSALpnhN\\/TwEugQoWhBHiMGhmjxVtksgd0fTygUyS8vPGovDrxH7\\/ve\\/b9ZDv+umG+t2uo0UDbk1O845JPHeh1+mde4oMm8qa0MEH\\/r7fT\\/be3bGjffMqefvKfCe8bYfV8Z8doxiR8VZmo+8eSnuHqQIhw2rZ5K6zvUlDeg\\/htn4ZIN8vqePaBj\\/cA4DhFrItero5MYHYykepdgncv31GXkbIi3I1dScBXiAPKR\\/Nj9XfJFDZkl9xgreu0mi\\/+j44y23eFXxMvIzol4Fux5WhyvEE7Gj3P+KeC+alhr7uazkIADOo4r7Z1byqOG1+7kj3JsEyIRHQoUd1uyYIFtcP+uc8ah91RGPRUq+StdFvWisnJ+PW0vOWJnbK5aD411yySUeXT09G70p0pizWS94cXF7xx13nMfBLHbs5GTZ17JYDZmJCT4fvFqeJxK0+yzjUan76M3f97adA6LB78J6P2qHzsEFZOcjmdaux\\/J\\/b+7cuR5jPY9pBI\\/IZvG6nGSPwli8NwqXfWXpkcdSEo\\/uj82RPkv32KMWdr2Sw+Hi\\/dMKehQs+\\/6SSy71Cum8HtKOdStXei9Pn+4ddsihXlmiymxEKMqN0DVmIf59OGRjGjyPNoQuDzXw\\/cF2HM9nvv0iePN+fZh3aj3vua7SjmDe6VjzYPOYUKUdTCP468A\\/RBbl0bNOGvj5eoboUQvTucWV14cA44mj4b1y04Hepofhbf0jl9vveNxW6X3vTHi9KzVWXDPhOpuXCtsFk+MdL3fX0Db16M\\/n6Pfutqx\\/czCH67HzV3G8acXsKxPhNrYa13vvvdd+Ztzn0Z0tflbrqOS1WzLDxkZ23VNOOcUL\\/7M5sFQmVazZyhVyu6S3In5FckLonf\\/+IePHcGNEFweICf9er\\/LyoNzFGZEMy1MGDx5omjHr4\\/f6Ks2a4IxpvzO5UuUV2mjDK6KU6mEpn10xVtCDUgCHtJw+Iyu0C3Dif69qgaCOLWvxlcNS7IGyu1c6ohhNLokQR2ls8fXkwgjJVA2XWsRJo8rK6X4ER8uC6LNybWStxIYQIVfnUn4uYLPoeYwY7SfVhXyqfZxiE\\/XHlBUPaDXPsb2f7kNu00K2LkulUz37sRm5O+xXzQeuukNtxSYySgrHjFRI8iT35XjOxvqmfwGyHKyMYumTq4gQM+mppxZa1YGsrpFx+KzHHns4uZgDrR+oI3s5J3aXPdhDJRX8eK8djVK2LtauXVsMKbQulAQXaUHzJ7dS86WxDz5XakU\\/UPcyYvEW\\/foEOzrFBjJd0osEB24BVVbLo1yF09iXm8CNatuCQxhq\\/eh84Ghu\\/pFibwXtCNrJBjb5mBBNuigR7XXQ5Hrf5wdYqKYjk5YQabuZgQTeyF+ivJ59Rn+cd3we+\\/BH1RQMYEzFvlYUSLIs4jk7kgpMQj30L7ljKjwUFB349Frk1f7kqYGNEMGAudBTihOxbao8P6IsU+Cf8bWKTEKklchta9COyBDWeCFc5P5JYIJzKS+nBLliCQm68jyKDUQ7krAFKKd+VkeywA3SxKtfinp1BNSzcFFAwnY+fVZIrJgtopR997vfNdLBKSefaqzlJ598itdKYfGShfjxf\\/2QAiteaIVjNId6lL9cOgv\\/gnwoGR\\/56lb07lyJTw5bh59+ZgByi1bjyTXjsZhjznIPhtw52zbY9YZi6Yv2xvPRavh7nReD8pDrX+LZjg0S6UaKR5NT0OwIIGZJW6QWK9lj9DbuXfH71w9DW8OJpuxylMYpDW\\/hU+O2IN6xmXthtBI15lbK4ahtWuxKyt3cZG238PeOueTCS4nJpZVCCmh5cuPVMU4lYWrhoflSewzFeO8mzv9bYjp1QM6rfiyg5GvWSL0KN\\/TCMYf0x\\/lnNnCXmvGsBD+Vea2Fjkmwm8iPTqV4xCOyqZo6q1DmCfZni+srrzzC9hQoWOucnFGhotoIPhxYSezCt9SCFZAhqL0UzZK2E7J4+eWXFxPVAUihgQ16g9giLJTgmIXd8wYCMq2oRRIcCVpQLyctavvg+XQ1EWslaHQ\\/i38rDfujH\\/3I4kJZMsU7EjidI2iupL8RtH2cyvH92EQWUMr4pZdetWfX57\\/1rW9ZQljnMV5o0AgpkdgFLQ6IKgE4KQv3rW+datdZuzbFsp3t\\/9LY\\/m\\/iZl5cIOJdd802wEkSHY05JTp6dBj77j2IexX4Fk7IK02hdpstDbkj4chu1VtqnBVnB+mZ4H5EHZRC09wJSFG1Q3Cf74dz+b6ErjXSB1H2J2THeQxmb5Az99qKn0xtwisXdqD521ux9jMt+Mk3I7j4S\\/sxeGdv\\/+nLMHMBb1jolfb0VfRAaknM3+egmkF1wlvHqGCdAYQ6KtV4VDxCVVeT1NvNmD\\/SvQ0bX16JA6vW4IpzSMqt5+aLrHgOsxVcLhm3HFBZyBU4BG6AFpy0mmBwLeBg4PS7ICGqQZUbtwvKFUkiz61qPBW2hiuM6UDRp3BWKzHnCu0SBWO3u\\/0Eo6a\\/PXbV0hGgXVIUQkg3s\\/5F6GRAphWHTzSwCy64wAL7oIxEZUNCXLUoDFTwe3WqAl6CFrjJgeuqlyycvg96bOr7JUvZWHbTRu5v1x+\\/v\\/UPOJx9Pb5NlsWosaMI\\/ESKBYq2y4+fCihPOKukjnwJQvkHskbzsQvJgYyzwHPAQbiRZJZ0JSsqeFSyX0slFWInx6STyKX2FI+LdeIzgwIGkrni1h6xYEeePkpW+9AnHP2zUPCpMIZciz9Kmhet3rJ1lbj6lmrML4xGvlbAaR6H0QX68We5KaeeW1sMqSmSUEtWoye4y1IdoVePJRDp6Lbd2JTSFSxrvIP1EIynGtVKIeqQwpSiEnhUWoz8wW8gYvVonsUAE8azPOebB7MD1WFcvDXoNdhtOKhF9qc\\/vUju4eNkEqwuMufN\\/94N86zN6gv+H5Vpa06oQrmJ19nbGB2nnno8g9NDi7kuFJOhuwpc8HsJntwuldAEVeOl3Dvx6gJ6jwa4d\\/96Gx11UbbNHuE6XeV2p+y6JE9YSiMSkvptNkFVvk5CqQLJP\\/3pT5ZSULJWwqXe+RK2UiqYFoGO0veCshI1PlLlQBDr6SVXWu6mFo3cVX1WgqnW7eoWnc1li2hrznfD9aNzawPWBmw8pJd0PVkd38ParXrG9x6fktxnsJD9OVTOrYz9RNdvXk9k952efGDEdQIYNhTF8vcAH9iFFeNhtyydXHvFwYGXE4QYsn5f\\/OIXi9ZOSllrqZQ0\\/YEL3ZDkMuO\\/ffviavzH5Ych1TuKx5aH8KfFE\\/Cjp0\\/AJ366H076r1pc9lAYf+J2xCvY66TbYx0y2ehl3Dc8Tm2Wp5XQRjsdNFAdkSA0LvfzbZUWDlep70B5C8tZVlsd9Mo3SDaetQWH70Wrk34eE8bNY59+jr9MW5Z8xNxQEu1ZuOrFiy6YBkmLXgtZrpbcLFkJ623pC0VAAFZLO0HGSrxW9me7hZHVjFnVfUNxC7dg0u4AnraP7eN3eA1gy1hP8BLN2RGU\\/QeEWV1LVkoMB\\/XX1yLWfUlYiGhRcX3TABBNuO5V96fJ1WekBMScUNPZIB0QbJAiwET3HxClYdSqpRi21wgsXLyEMctKQu5DjPN59Xe\\/1zPxFkwV3GoOFWwhpP0i2HGjB+DRzwPnVNyOjopqLEn0wUW3t2ETh7lCIRtbgHWVwQ46wVZJENJuNjrowYSy5bYzk46QX+1uHN18le1Tnrcjap29zN3hrr0hugxxAnLVrOaoYfYuxj0vOPq47ZVqPN59pguVEyEMz8zFLy\\/QxpwR6+\\/XHWfyJpG3ooausNfDw91Nt1bpGhmIoNhY8ybBFhVOX3UoUS4MIKAT\\/lvcS93c2Wf3slhEvvcVV8yjpZhFq\\/YS\\/nDHc5jDlmZNrW0owlKhnn2qFYMVdiMo0mOlxE1SbiYaNs34\\/6h7Dzg5q3p9\\/Dt9ZntP7yGNQBJaQiihg4BIh4t6ARXEAvbOH7te9aJevSpWQEQQJHQQQugEkpBeSa+bbN+dmZ1efs\\/zPe95ZzZwL7khBP7rZw3Z7M6+877nnG97yimzmtxcnLBCfp53XoXhfDlG0l4t6U3ezYVp0wEuSn6NA2ZSespZB3w\\/3BzsVDHykLXMfyM+koU1T94xo8dAxPUUMKnH6UB5f7u89vXLpfaeeOIJRaszrbSMbG6YcvynfZ\\/8OlNRShmwduM9tzUI3xtRNRbnydfhddv5JOeBbNIwgrJhYPCXaePZZ0ON066066i62quRc+JEM5NiCv7UUxhKx9NuFKyIiBwEGohVlBgQmcz8thTcNm+OGQda\\/j1W1NoNe0APqEgEGQsEiwrZonN47v9msAcUD1hiOnlw8X5adgeFiZmVMMrxw2Jl9xtxc7A1UrbXTJW75+OUeXCnoe8jQmX9NeY2oRPJZe4rDjJujJSTgsFZwZNS0UIffNC4MRgQcmo9G9KTNs25JjGRSOHUBpebgpLfQLnwTkeKe+WUIw6TmdNflXyXCkJJFYRrPgP57iaQI2+8ezOQ6rgmR08llG9wcKJRM7zV0gWjIqiL3fLVn8vYo0fLxAkT8U91qpkYBk+viFTy7LPOk\\/HjJskNn\\/qEnDXtPDnxMyeqjgq1Dq1bC9NDdrMefPBBFbTJ4GDhZlB1L+uFUIGOGMh3hE6Fwj6VWuAEMODoqCzDCfvtb35Z\\/nj7XSBmUu0r665FprFhb4UrQmvhZFxoZDb\\/\\/ve\\/V\\/oJT2FKBtjFwIOD30\\/azapXV8rODZuAEZ2rP\\/vi\\/C9INSJTLOMoXhRMEyfn7dCInXWQHDcfXpAPTnxN2qtHgtnfKdFtn5FFG+ZBZxQse5\\/RcE+o6XiNczhmtZ1F7cm8FreOD3o+6QzBzeZxbZTsaY9arthfWsTkKmQc\\/xcdueB3UCMFXpxy309WyvG3gPg6qQ+QO3jr4Rp+e+pLchrspa97DlkU1K\\/zkaQkqWPiN0yJjJjWgRtafGVNsDyVvbyKjUrGu2T9mqXStadfGlsqDaYXV5xMmkOYB7AFKvD+lptoHvLuZU9PXFNwjxFIM0k6L8ZxEM0WsgNz7IDplPm0oVt4c1lXLJZ5PjvAFKuKhYXudygZmvMHzXint9dEhKFDUXxniBQP6k31OsCFSn9lKWyWNbS279quNY6qTOdTLjPcA+myANLJCRPGa5uf1A+657BlzI4gT35uLp5+bIBw0zEyYgCvm4HRhSmqtqDTTrYZ4obL6\\/XWVFfoO6SqGA0\\/WDPoqVlGstST0Imk5aBdyxhgl5Medizu2WVjg8X+HH8vQdVEsLB2vfTCSzX6MXVl\\/yqZKnV3PSpI7jPHbtnRS84aNzNnev\\/4R59iD194+RXYBgMl43fuZe4gdy3fIkNgY\\/fcc4+UIQ0h+LjDgOb1XqdcENWpYTTiqKeppslpFuDn4OTEDeffnzGax6vrMA3uEA9RZh2JmJkHcZOxw0zUUJ3TTygXCD5QQaJ3FOkqfOtR3VQpRSTNbBoYzATYBmZF1WmhPSrbqS\\/ejr0X9xsAa76YVEylQiYLou4waXSe6KBUSDWqkm+UtlcpaHuAj1eI9+lmYTC8YDRqjZbNasTJlnJVHq3xMGZVkA6LDOmXI4Hm2s6FAfYwTT\\/S5NyBY9WMm3r+ZI+cPrWocgXt6FbNWwTm+uoO+crXbpQrrkaBgJpzcHK8RrSTzoVFEhonFihtPQds8W0dXxg9+Cc3Lz8tBYRwL6aBv\\/vlX81QHnovXKgq3wewse42Z92m4QceA+M7BPxp2A9OIjt5zmaV0MCFaUG3VtqPLGa72ZhGc0HympgGkbt33cKPyeoNy2Xpretk+5a1pYOejssasPImkbNnY874ITQ0UXpwj9S1DJKNO3fJ5s4OrZd0DJYplx\\/Jl4UOZ1pZLMj\\/hYO878Yrr5Um4Xl\\/+RPjZNXQrWBepOWkOSfJ+m0Y0rc8JwhCEoP\\/XmTIo\\/K7bzfJTT9KyWaAOIugp8O5AmAGnyqbkUnvlnj2V+UqnXM4ryrSRO2dfc5pMm6CcZPqR4MwHKxw6VH7fljxqvfEKos+BOXpues0ny8Fl+HNVKkqyuZuhOucE++ZgdLsrFgYwMYuWX7m36QRgnkugKlHoqNWcKX5M1EYfUDv8ZUXIQmHTPbSS6fKbfdu1KYWT\\/AcowcWaaXP5OMfOmuTnlZ72g+TcUcNlUdueUB++8s75I3tW6QPVJY5I8\\/TCPEj\\/w0y56yzBoBa7czM4jR54\\/k1uxEsu9s2TzjQPnnmHAxXX5fHnrpPHnj4fsy4tpm8Il9CYVBdmkzuyWMnmAQMVsWRUMCdA9qxQ7mui12oHOrb6Gcl46z9ExsDFhXf5XAWq0D1iffH9Z7nc\\/voh+pzg4I03sPgwUaAFagocZquGMMgHYMIUP4gInbfLtJNnerRKEPjlXB4MwwnV+l95YEL7LZ2V3FGau113nmr5dd39+i+8vupcfP2kCFVuTZgHO328jxkosauablJaHl9va96+CFNLyPxiXhkOW1ZJFAT5XzD9MFVYrGcnO+VD8PK5QvXjZTv3PpvoN5\\/UIa3mFmNHx3M6mAL3kgTfnYEEOljTB1fdJQWCTvyd6oGxmB8bQw+K7FAGvE9552wUhoaV0uyBzbF+UbxwoUmAaWqeOV58tOfowbMrZFbvj5SxlR1y3h\\/h2FAYAHicJTbViySeTuBBgllgFp\\/VU6ofUDuu6hGTsOvW\\/WPF2XZ02vk1ttvkwVrlsgpl18oj7w6b8CA287MxCE52hy\\/fGNYHRRuPrNRYjLn9MPlZ9\\/\\/qbyxaKtcdf71MmvCGfIQ9E1OnDZLGsBJi+0AKqO7Vnz96HCCiBcJEl2BmgL8xJI40kAqj0XNcDFY1x+b+nDDkY9HiFkCoIXGwfVoRmHAWYGBMxooFXXNpC86YrIpmhTrbffS8Qhh7MjaGrXaCkdaZUNrTtWs6YeQBFIywxDpkdLB4fjjFdVvwLlWSz8\\/CIobk2unSHj3KmjOvCapPR3y3Tt65U9P9oF3hyYS9Rh7x8pw\\/1hp3v6S\\/PiEHrmQIkwc6XARhnMayegorzx2qyiQtzo+sEkrprUerYdD8Pix4yRcYYTQCJtOlG0yy04pV5Z7T+Z0Nj2y2lzpRL9Tb4h8\\/pMT0cX8iCLaiS289dYHQUvBfaiEVAKGqQmo1gQVnVp8iy6meaNTpoRlxuQWLb2Lqkx1ilAdnYcjT3Xm33SU8anf9HqBaxLmUobK87e\\/3Sg6x+Q3c+EGDTsZpG2oC0cNtxL\\/RDrH9ddfKCMHN6u+fwn\\/JOoPYH2nbQfUtu+50Pmn3Wy286kIFgfZ7y83N2Aajf169z9+j8g3T73PCC+iexDHAOyeuU+BiUAyOUCMttyi2VJLrP1XuWygjXo8tfm1MJo3L7ywQGLt3cYpBO8lxmLI92ZtEY4hKVvIlNoiO8zhIm9yZD1YvJT\\/re3Oe7h06Wp91szwqBx28uzx+qwNSyDtskeqagwP8LLLLkKDxW+EN\\/eDeuMzR4Q+ZzZM7PiVUMWg982yiW+po3Mo08vWmjT0uFC3hevhwd0hdThlTj9lmAqT7toSlK\\/9+FF5YGufHog5J5L5kkafUsdbwFz2Z4erQq92FnmIpipQjYFXB7Woq6b45cxJDejQtcvD4HKdOasS9RAObOyZ2nCGBzfSDK+81lOQ3zzD2gRQnsJu+eu8Ljl15p3yyx\\/VyKKXo\\/IsAtZjWyfpAlue2Clz142Vo45eI3FG3eDDMufsYVI8ukI+ftN2TAYHY4\\/iKMDNX\\/jQSwo+\\/s53vuPYUBUHtJnZvbJzHftwLJjaleBWS2KkKFVdGhp8hOLCjzudZBveI9+Ht\\/l2nEZ\\/efjHMvmkH0sF0pokNdBqG1QJDdgXVx6Om8hiLsu1Frn5uflsq5vpJVNLzpW2bdkqNZUVUEWOmafMojpLuA4gUyS3Us0TeVouW0twPt5\\/VI6dsBo8PJPh70nX42dpSBLWnEblvSxZMShiRWMK+57f\\/wes3L4t+PLG0R9Qd4dPmiw\\/rlspR43NyC2XbZIoXnLnNiM8W9uAOB0GuzxpqEiXnfigoJEt\\/wlVxRc3cGbHOprNkkHOZbU5lWjSqYLA3wQpdsL46TKo+TD10WP3NQK8bSbPjRca0D0+WGiUd5ydc2j70Y9Og4jLRdpF+9WvXpEf\\/\\/w5Wba5z\\/VU43X6HEK4z0Gxp7PlZtZWhqFoEB\\/O6zIKXHlli8DqW6MmX4MnWqIXnUzVyK\\/GvMuc2FZXk0DwuXOjWgucffY4dO1GKHeMuvz8Hs672BBlj4T458ce240u33b9GpH39Duz1\\/q9731PB89Ev7DuoscZIxQ3lN0A5cYfdgFZSFFW7Zu8+qdlNeeKOd1wvC\\/0Kyc4+e6771EeXVFZQ2E3AtlBrHWQyTiea+VkW5vK2jqDDAXaPlmZcLdu4rcjlPlxvQHH\\/46\\/LwNV5rwYpgYNJUeMqNHOMIMmQdTlup9+NY60HaB3P9Lx9\\/zqv\\/4M7GNcL4gOsuAAI\\/I1IxMai\\/VRr8xzvowFaqN0B\\/DgXJk1q1H2VxOV98yYgRhPReJtmfmUg995v8qbJ+802h1QpBsKd9QT6nLyibNXySmHDcLpukL+Nnc8\\/Ntq4C3WrKvWk99tqCM5ryPTjQw6n9JdrtkXEAjZQqZUyEvIkn5h2x2XQYG9UgOrl0+DoXBYyx8kze4UZldeqm4Vx8rjK4+TB1f9GRr3O0xDKgZPAfzTg4+nZDSOrWvObpfm2oL85XPz8OB6ZCtsnD5y9MsS7WOkCsjDz9XJ7U91YDrndzZur7kMONbkERWQTOom4ziAC5g4SZJIGQEJXmbL3kY5u\\/nKBZBqsyFzpBUGa+PC59g0FzxG+IbJ9awTx8vz\\/1qKawKoOzlY70vIt0\\/gcEYJtmtWnm6W\\/7clvjLbIHYzG8uroYi+lCHIYWxAtx2ifYjqj+r8MJuqVEvFE2bF4HxbLXt7KnQx\\/vGeN6B9U4VF6Ljj5DL7CDQVSqIASiLwlBUIb1\\/Wve3ChRKZH13dDz\\/eLrPWN4KydArWARj1viekLtMBRTqDu1g1wvzO6nhYWhJVcnTfAnnsbI9MQVa0bSM1QZuda+kwqx3zQy\\/AFsTpB9HQ29uKVHVrVA4\\/GpkJDt6qUFg1cQqFoDsot7bI+3phHOjM7oAiHR\\/sF78Ywo0wdkEEOzzz8ibDGHY0Torl4v58ZvmcG\\/VUIhIbzhepcLvPIU\\/oTZ0tRiCMogbA\\/bjAOxGmqDOi5Y+nbKKKF+9B\\/XL739aDfm8o+axTqFb8pS8NRnRpUM80LiriEoNS4o4FnOFeoVgYgJ\\/kZiOyw\\/LbCCNjF42jAXbUbK3F7mY5okHfQsE4kZbTrzI5E12SAPfy9x533AwwBGYpkj6TKWVl9nQtL965waxQqq0ny1vZfE\\/MOJglhJyZqGVs7Mvar8akPJXKu9w2QDtdCfhdu7qETU+qR7sK1++QQ3ZAfQNkBnwq6zZ3ya2\\/QfPrvieEiorsEfiqAw4uVDTi8dBR9gSRJQiL5513mK6zQLnEOoaVgQj5ljysTLbS29+rtCtTNsBZKpXQ91uOc7Ubjs\\/fmkxacPkhi3SnRJqldTy6P9lNcsf8kPzHH5FDg6OVSfRKLfwE0Hyz0ETJVqDdDsxlKgUlZnWfiRsqDk\\/9ZNxAgRjWi91u9hJvRLcMzAFC6Q4HjjLbgcrCz9YtzLZqq+S1nT3yOJAtvUSIxZ37SSyhlyytSm3A\\/HxBvzy4sVpu+AY2G3L2eF9GqnGSNTcvQ+RBQyK\\/Tr8vKU4qUtnmpE61zrA16SIQ7M23cg9046EuInVNSBq99tprdWhNDRTWWUxvB4Ua9Gd2dq6TNRvWoybtl8EjhsmEybNlcBNUyIK11MZCug1tMQf1HySaA5EWVjfirQy6DRwbFcpxf+VESju24PdysbDRFEBNmfUC4UiQAj4dGRQ8cLOYeuNpPbBCAATk0TyoJcWusU52RBvkHtTGfdpZ0FYDrLfoZJTRZgtbfGy3F4r5AbVb0W2rZQ\\/KhgtVd6saeCe0MmmPHIEsxtw1Wel77ki58topMqj\\/XqEIW\\/Merqm8VLPcDqWkG+8lmoDE4egR6pXXtmuLTuQKIDxSdyUL++UARz148ZyOvSoBcPiLXHzFTKnDYVWpbUyfkqXLMxfrI2hrZ2v+ciB+Bgc2cED0YFceIAycPmnApnBKN0yWFdCS4BodggzziovPkGfhPbZ4Ywwla9JJHD0OGr6gyH3lEXhKuUhdGPLY3i4Hk2gaUV5PXnVHbDOSHKq+voIucPt8qcGY8waMd7Y2irVtIVs7+hQbykJ7CqLmhAbDD+MnJfAOXwX14DUGmaBrx++o2TqnHDecXejWm4A32QoHMZKyQ8tPRkLbUeQmGFkzRMWEEtxaVAjzm5qhadg4nT01NNSj43aZTD18kPR39sgscN14aOT7oElSVT8gXbUnq00ny6UCrcGk3aAcnNPoon1r1z6MeBng7GqcdyiBzraNR2tcvi\\/C215YmHJXhiKOEP2LheKAuWXhILXP\\/6cPbjjO41RpGtEl4sXoAofHvGdW4v6skQsuMffTIbbDks1pVmPzNfITpOrx43dK1y7q2aQNQoioKGzgLDaNH8CKXKqg2QbfM6FzVBEIwWSzwDFM0O\\/ed0sDcl16cf\\/J1iCbnF3oQ7LpEs1V8vLTn5HXtryMxbtWjpw+Xv4M+xY4YMFhpRaYxiNlQ1sEpyXVuWKO9HJWB+K5QtxwXoFgYVOFSg+M3j6gyjOpLr2gEZEmdBEHARnSiXk6Jif0TkCTg8X+Wpy0i3owJeyq1EXqJ2ZSZ4A92n0qYAf24O7nAAGpwan15AaDxp8Po4\\/i0pzUPiHasPBWb4TyFC6jvsNMi1NGpNmHWlR5cTjJymXX7KK26H7793L6f6qM9rMujTyoGugWsCoKNM6Aq6Uf6miJnZvl1a2b9bB5\\/K479ZorKuvk5DPOlTvvvkt89UbWp6KsfrODces8VB4B7YazzQmml5SF2LjhAcUieKhMo3QIe21pU2ri\\/xSwgLkop1r33g8XndXrZRe6whvcOptlQkLPRJ\\/7VoPa5vMYEGMJ33iwP5DJ5MlbBCBCRXwB86vAW+lOQfT2Idhm74QK89VnIE\\/JqbFj9ZGG7V3R9Yg2XYb0bpVm9AGawU4fhTPs+A80y+1zO7CZazUq53Jtzurvl0nTjpCXFyyRKVOPxkbGvLQi6HoVllN5eCgFVWbRLz\\/60Y+0AXMgm+7ASKyIRKSKcG5CjNprr62DC08EqJDR+vcnn3wJOiCPytadjqVQpGIADpNrxGosai2TZleqViaMHKGkAp7UjCIDDRTN93J+tH17tmSSZhpzLifMa7lRBE07Bo3EmxV7nY6fWgSnS0Kw\\/WbDWWQMUymDyUsPsNYq\\/9MOrPe1Umaks91Ga9ZWcDapqRkCWBhhoP6J3xyLLq3hr8XwXh8Hp45e1pSb8JTVEuWzITuoLx\\/cl+v1c6FwiG9MLkwtZ3VeBk5C8VoVZbNJ50\\/wa2V3a6HU8RyAyimV6AfLb+JtICuABqYMb47vm9sjVfr9iyHQdf\\/9zygYYN26XvjWL1bwuc32zDwXEQ9n8ze+cb7yDoliIR6Xz9dKyVvla3aoua654VJgLliVbVtH23vL16VlNiF+5VDBdz3SdXUHZfc6SBBAhuOEY8cgjSrK8s6Z8s+nN8qLa1rNq0bE1a3IpKLQlqrBGYnHDy5dAc2EhAOIDvqbEARiMqw2Kbd8err0bNwpw+Kvaq1HpESnybSkEYuADq0bdxwjW7ctl3C2W1OPlENjqxbDOE\\/pk4GftOMwEUAozcYSYB3QZgmvh1pN+dIqG43L7B+q1+UFA52XGyUgFHkIUe7lSr42wthGhq2hbPOEBXa5mG0YaPUCxFB5XUPxgGdPFrn8dJETJ3O8AP+iZK+mRRsxu17bVpDf3RuVXRsXygchc3HH356UUWMn61hERaAc6s\\/bteDLh+hFv20GObUfddm8bOFkzGNJqBgmbkpG0\\/Rk\\/2hdjN2+fjOTo6e7NpXMIVBwZEaLpW2r6M235GTJO0el1EDblBlJe\\/V6fa2ELfi9OxTH2oZrXrRmpHz+4zvkUozibv\\/PCvnevQl5Y6NfvvzRE2VcYJX85GMgPiORmTRytewEo2E4Hsam9lp1n81lO6QeEXH0mOHYdJ0SR5p951\\/nyqdv+Cw609VuZLNIJD4D\\/jcznZ\\/+9Ke6HqzcxiGb0\\/3gB0dAfuB4HcauWdMnP\\/\\/t07Js5VY5jK7weSsLVnoIVufSztX05EfLmtqLLGzXb8ygI\\/kCdB9b0B2tEr5Xq9fhmIoK1cTZDo\\/FMq4WRijsN84zZVjbQMBsOAqsZp2NwBkhfQYCvkDppC46ambK8Ruojc8NZ1O78oVt4V8WLWK9qG3ksbLtVB+m\\/MFpp7TgFIZUwpdnIxUf4Sib4ZBo9OmhMWrUIES9WUDxXIAabzpO3G49lUmutIzzcqyfjXTlXc1y40ue2mz0WAOUopTYG4bXWLYfVOSyVLtpRHRYDwM2kJRPCzz7pWt5MD4UG5ofqAaurQGeF2KYFzz4RiJDOhECunw7L76aA\\/\\/veb1no0cPgS5MiyuLTvCP1cdkidPDA2\\/tBn1mRKXw3hHRYwO8ZfDzmVu+IsWMqIPpVVfe3kMX6Q4bhm7kymEy77F58lAcfDFCcUAumDX6cGmjmZ6PMuI5fTiVkW5g93if4uhRQIe34HO3e5qDtSDmSajveqAwddujHlm5Ny3XfGCknHbYWj1wm8Gn42JKIOztQEfE76nDm98hKe4rn0HJlzN3wuDm5bN92hStg+NnDP8eQOtuMCIbUnB5fFfWeCnHjIozdIX1uaY9DmMlW6OvSfSMH3OthNOGDeC1svwL3gNz4CCbLLpV0\\/r\\/meIIXa+D\\/TukCi80CVC0b3yqSY4Yi9ok\\/YoQ403V8ByRaCxio8CeAhfZ3d+GtLRNJuBlvwUl40tnR+Qnv+mWG888Xf7yyPMy9rw5IACw1dFOlzxpQIOgCIa3N5xUOfdwoMmMO+KkNCH6kHkNVrUvbwv\\/\\/tKMDw2sdKnl6Vp7mSnW1lIzsjBwwFCUckJ2bOBicPd+emDDpsZsjhC9D3SZeXXD9gfi+vVwzkg1Zi3Zu4qnEXiNmZB+H+K+U8sEnP3mNc9YkTA5Hemvy+yVK34zWbvFq9a8KqwmduJlvvYIsrFIG9jfs6S2cQS82YPywP3zNFOqqFwjtGUPMcCjfgvBw7yYBjsda5kbc\\/vebTIYB+Gwljq3praS\\/Pxvyl\\/YA+5ApfgO6Mhi5\\/B73\\/sXhsd5cJqm4pSYgFoloCIuK1euRV2SVN9tRrUyKKGrNcIIJOXMhKK4qJLFizvkZz9bq1GN+bltXGSx4aZOjSiLOJUbCAD1+0svZ12uCNaPQSKuGvSZaROnofCdA0R60OlQZveDuW6QI+JYEGedXxogxcHqijjbzhxfAeVo0drpuGl48F87UflujFbW+41lZLBSzBvDKc36rwXKaRYFo1bdqMc+9akTNNJTMuDv973mqMf70AN25maUkCC6BT1zvrZCXwOl2SLndMEyeSzbEDqkH\\/nS5vU7\\/\\/OU3EONZXHRUQLUWWvBadME96tm9HsNWfX11yF69cqryIBibu3J54ayC3jb1xTQcOedd8PpqF3rXD4D9LfENmOjoC2QaU8VNtbU7GLymVmUkVUcYL3Ohg3Vwd6pXMOB1XRICRtnkjI\\/UVbu9Mvdt6+WTV1M3+DiiRN+4rh+2bkdPtY01kEEjAHztxWOmwkVJcoae6ZijSONHdXmYQ6GYzGiHrBZu9Df\\/eeqKvnksAbgA3eoy2gdWriJrmrZtbtd+j3OIuNiZvcza2SEtbPqI9QADna4weeD1v\\/Ly\\/vQ3Fkhu6JHy8+exOsnq8xTYe3iNXqVZigecPQbO5zzHZomnElJ1rDFCiEHopVQ371sGWRYs7\\/cDv3vo6DZcsNVLTJjOFrb3f1QOQsoumGrNyNtmBvt7pkhj\\/xjm2xdlUYd2yinnFiU2eNDMr1xrzbqit2tMg4o\\/1uuq5Yv3BqT\\/\\/7qbOBR\\/0s+evX16Pw2Oh5wTJMr1XgliPcaqfHpqCNLrVC01iNVja4q2FvZP+ff5Xa\\/HgwOszwdikL1C7OxhLl\\/nqxf53zpYNG0UD1N8EZHw6JoFLwSQIfTLETgXeCmtaon6ppgmagJaYZCJq9fSyStHClSX4AsqFrTjaj+\\/FK\\/LF+H\\/mUyqll0daRRoqilU3E8E\\/qVk9WCg6y9cysA8MdDmqMRwsCPge0+C1FviNscY6TjPaOSW\\/no4JBuOp6kl1xypBb3d3x\\/oexsNeOtKZOb5WufrJMJoErsbe2TPTtBDwE0Z+naTtnxyiqTgaC48nMAmTCndT7nqn+aEKUFXBAnT1w+eU6DjhNMpDD6lcQEeinB4KjIGZge8\\/TggFqjEXygyy\\/\\/EP58WmdrDz37usQTZe3T\\/fBa8HsdU0ZscmpGUlDIWxtSHfxX583HwbJt4EvhgVx99fFgHKeB6FgoQ\\/A+krGUVNRUY2Nm8EBxAj+xTHZvIpUGRhVIGdH5lkH\\/DipL2IA+GNirqbIG7ZMbP90jt9y5AmyIm+TYE06WSeOnmffNMytYHAjAJZsBaAsvZAhY01lA9lt1PA\\/FprPPIu9kJOWsBu32sk3NkxH4z4Ky2J1InU2\\/uZh8qzkeNhwxBYR05fMFZcZznks8qSHw0I4mL90gERvZJa86FqliNw\\/SognFHp05FhWjyyyKWNu7775bPnX9BO2i23qaNT61bWxX85BvuvH1FdKFELFt8xppmTxKps5pkWsrFsu0GTGJQ3Mj3r1Z1ndPkj8\\/tFZWAPOY8diuvF93UI66AeimkVwRgLJ9AMrAadR1RTW\\/Mdom89\\/olkdXD5ITPDuU1pMB3aJ63FQJHN4u6ZVYmdGhztNthQ4KGhfBuEG\\/w5ysIl8tHzs5JuOCD0FpDDMZDAS\\/vqJZekOsixLYSEXTmCtSi8WB8oTyA9MigiU5VUcqd9pJc2T+I89pdM2Dp3fWnOMBpr5RbvvNHxXvqarUqDmnTaqSs6aju7YHdQF2Ti9QMAFafFfE5Lu\\/P1vmvvAqkPtZHdCObOqTL1yBzXbYGMhyALKG997shxsr0tQ0RgjB1PNy7Zl10oYA8Ed44X3y3M\\/I\\/OdfFirOeQiaKJp5UaYYM+rEoQq9v6FIg5xz7uXy\\/LwX3ChXLudwqNJMeFzoxuuDCrY2rPxZTQmCqqZcNNo3mk92qA5KOGv+HodupWYxZZA4VYculnoq5RGwkLaIGLT2sUbyDgZ0j9fMgxV0j91ZYC0IrqIHpU0xU3QrqyJ6DJFgPe7XMhnU0CRRjJae+uffZcTQY1Vi3QIQCBWjhIdV7n4n4kQHVNOxa7R48WrMSeI6J2HXh911j6PO+\\/LLBfDb1qKrWTLh8Qc8+7h1AvbkCWqtki2UMcj5b8pVoy\\/5Yuif4ORvqUGXNC533PEa6sgtA9+ASz8vod95QkHXFZu1Sovsp57qN3M51Ropyn6l5A4qhcNmRjZbM8UBXeOpTfSCDAxyqrplOmXUkClQ7FrLNxDE1c\\/AbgJ2wq6\\/vhFdy+O0eF+61KgwcwaZwg00ZNiA1rOXX36U8slWbVyl2pyeSOlesUbWeiMQdlAcKT39ycpgemk32zt2mXmnPoRlw1Y98IrODeNnUFxPDL93\\/2MAO9cDOstW54ZRE10rltj2YNUNRyCFkyoOdIw1fMjlK5drPUffQHLq+KdlGvCgso5J+4IiDlmkW7x7qFzzB5BWke2c0ZSUs85YK4OHfkB+Mnev\\/PQJ5NM9HZpXk6zjw7wnn8k7mvcYMlJxmflGAOAw4CmDOPV4CA6tNo2ENND+aGUB9FAvd8zLyjmHxeXkuoTsDE+Xv+PGbOuo1NBSm99lTlLeVe001OqjG4XT7CsztsiZnP1ig7yeny3\\/vWSBZKOGV9WItKKYjyPedYmZQpmd6k0Pc7K03QZl4TPcJEooDG4cYkI1ZQLg351DLTB63HglUOjxkXMEn4GoaUjv1Y1Gda0eYANCQwbJ2kyb7AIyRU96oGxG9u0WWAPAu6hLWkG83I16eP7mnMpKVOdXQwWrW+3\\/qhG8c40r5JJTYLm8ukqe\\/tcT8tVbviTVzWFVUvN4A9rKMYpcAOAC2sSM7cnHnlIWBMcrPGzKGfD7DtnfvXZ\\/ypi7pAzDIaOiL8YHgzCt007pwqGKEVDPSJ0cggmILm3B4OVYqxTKWA3FkpyXK3XizHl9PhvFKQpshhp5y4QIOCs8Ly4ayv26PRDwvbH+pO7\\/ju5des0NdQ0qc2E7lrx\\/rOcO1gF2QJGOD\\/Pf\\/u0D6NBdhhO7Qvlpd9zxpPz17mW64fy+UOnk8ZQQEQXnf274IwYTdwidbkjcDVElqqBa+2WVlsKOF8jginKhNfDuVmdK67Rq9dXs4nFy76EtFGCdqTfTdLEWKAtCITCEUunyzO6fmQJ+D083Yij14Tn1J09SKi5XVobL7a71vrC5yWtm5K+stLbGA\\/24gdLS7mQiKjpg5ShjzZqUyz5nQGQtq641HMFE2L5JyFoIDD3wwAOmQ+ux9LacW0Oxa8xfceGFF2oX1KLgyxkJB8MA4\\/9S01lOpU0vqnBP6Gf+wQ9+QN8XI5xlArhNn\\/04EEpA5GJpRspGCmFxPp+rlaSP2leaKblkFttI9ZdAOdYDobu3WxkkbKKwcUKdVOrn2CbUO9VIOaCfvnTmbrm0HxTdNyCT0DBWnnqwA0WmaWc3QkkqmefpW2uY44V+fe8RZyRQdMREi3m\\/M3uB\\/gj2w8nHT5ItcABdowrPlDxgk6VXeusGydMbDpNv\\/26J9DFnCBgKQ87RMKqhOhdstKgI3IiX\\/ObZnCNukz2ZIbKlUC2\\/hvcBR4PV8bV6HT2caREhnXdUlJyTMJTe7YwzTH2fr0CXCrXnGWeejdlO0DxEv1lOGRT79bUtMmnCDHkdKbBXn2BW4r3wocGGQ8mLyAnqDOSrqysaZUQF4XBxZW7zEH8DHdT7Fo\\/SBs\\/6pcNUAm7rlnXygXhMDsfmIsYUUFOlBYWxeZsbuEbMIPYrP\\/2CzPrgTBk7Yqye7JWeSmeBgQkeqtQ6aBnqDwJybYpZzsnjpi6XYH+3PjK+Hm3Le4pWSNqM1afWJ+QLV42SoaCQVOhZttuVpQzga73Qv2FU8ng6ncPBb7ROvJZDmHX+zLtD85zdpF4Cs7NGji9f40RGQqJsoY7DJ10o1YmOHKJVa8srCtXpW4w3tDUqxFGK0WYMB+PeHdiW5ZvsNgPQO+\\/cIssXmJcKapsi4eLj2IQPVfBBZ9yOj2eALQ8l0FNo1dZoPZROP+dWz1R0CnrMnO65515GWuqoVwUHauFzw4UCplCeOXMoWr8x41QTrIEX2wYXg6jtXyzmvqztlHJCS+CnQT3QEJTPmH+ltTWtgnmx1Gch5UOzUOd1SPPnsaKaiHZRc8AMVgMNSkHLgvxECpGuHqdmLxATzdzu2kDJo5GyfXtcbv3lGu0V9MpiPYzDjlXW0VNNFCtZx3lVBY3UU0KTu1s7FPPKTRfwmhM9gZ55RZW5u4pnxUHEDWdhbLbNbf\\/+bm84154d74NaS\\/x1rNfoYwihNZWT2LhupxCJVoWHwmvtxY3T58RCDO+rnNWgh3UhX4YM8sq7HaypXsBNRl3Tfd2eyu\\/toXPtiVTL2mmnyCt102Qh\\/QV8VdI5aKS0NjWzstDNEqnFfCbQiZoLmEQ\\/\\/QoCEkPrLW3oSjRAg41ZRIZgj541MSr1\\/YtFPUQp\\/exjamkAyY+uGCa3z0e7F5vEnf9TtxGFAV1fyIa78eS8PH6DyE8+2CoRpHxEf0T9I+WpFzhzHY6lOhybBFbFvE\\/wzJbGrNSgLoyAWyVpKh6Nkr4a6ImEOJVrwLyxwe1iDqOUGRkSpusswMIKqZVMn6aMn6Qnud5EdM729OOzdxQoeQ0SRwMoWrcH2px75NQRXXL9lIjUQM+TI5MeZAGL\\/HWy3NMge6vHQdFsvFz7cc724L\\/At8dRoadZUj5j+tiML44c5ZzCeG97+zo1snpZaOJ2Vfgjjqe7Tzt2p5x6oo447EIpR04cLJ2Pt\\/tgycCyOOXQmopwQaLvx0ehUn5Y4CFpWzEHjxHg7Ilp+cYvThBMoGSYArTjwL0mVRM1jFlcKOB30IRF17CyWCz8740bjzoE6mdQP3OqD+B3BHb5P08xpJ\\/GF7bS8dCoUZ88fjIIkLJFKY19WSVWBOqQbjqeAMRc3n77CqOi5PWaIsZvkAdTpozHvOpU5a0NwM1xduScgF6PT\\/N5aqAce+w0RxLcqc0ILvYY1MCKFVD7SpZ8CrSEYQTsTUol8riPXzMd7jdHAU0wEV27wVoA8\\/p4OrEUMxfsLzGI82a+zevW1EJzi7wZkNGIERCxsC\\/sAD8NAt3Mfszd0ihXKOiPUGq9fBGzXty4cbtDdDSiuOa2+NWLYOSg5lIYUAoAwMyxqNYyxA4ycubiJSiV7ZxVVnpR79a7VuwWpePyAH2lrjJ\\/lh1Xvpbl95VHtkPVyeR1aEnpPG++jwnjJ6DBw4wgr51Csj0AYtL66bOfvVamjCqx6\\/nsszkzd7Ne5obX5j8k188eAnVyOLezQANuOv73e9K9DGDhdexskSWvbJR0zVnk28gI36syEQ\\/\\/ootEpmN2d+29L0M70VGOqiLWkIxop1Ax7t46p5uAGz15ENLBeETOxgZ8uLVL0SFouJv1GQChNUS0S07nYf5MM84hGpG3yjUnJORzl0Mns6tdkp0ZLcwJjQQEWU5u6JDfXCZy7+ZdAkl\\/eWOTgQ6NwcuGIqZRARsAWdvqkRdXtks0U2PyddSk2hCFzqMHD7itbTfqPK\\/aMjCbU2UsSrRhMR07YzpO47QusESuWrfBg+DszTxnuHibO1W707uJ6ImAHD3uNrnl2rzcCVzgko1xFWfyOv4dQ8GkGOPZA8caSA7gwK0giqe71zAHsPAGwRSzpaFHWRdSqJOdmyELqCe4t4SV9NOyHek9Uvnla5ZrTWc350CKVP6goCre9mBGx9GTYzdI1X\\/RfCpIfTM2DiJLBVA0vmak4uuynI3L7\\/60Sz7y\\/bvlaoAEorcnZRVgl9Gg8UHI5s0bzDslh4E6U7e4MEB0zLPPss6+ybqnIG+pUuZxcKP7nEW0GmNgYd2dKKNnWXjYO9l4\\/gMr6Qp6OqUKKpCoJ\\/Y116DBctwIqS+Mlh\\/8f\\/NlT3fZD\\/Q7FjtifAaYdtBcg1GR7Aji28LFsDKZVQQGSA4XqeIzHNNyOB5ruxNmBjCLOxLzsPUyjCTPUEnGwyDAE3LsLHTwThwJ3YvBoAMZMdgRLZBhr\\/Rq34\\/+28u2ptVfXK2bwA2qMGagGqF4Lbzx9uTW8yLkQI68RnabnKqurj7XNQgNTDfSkQwRxKLx40H198PC95Sw1I0JyartYdm8aZQjbLNdRg7tdehBZhP2EpDrAG2N0pXR0lRRV1wcZ6MDkP5eyyAAYBgnMaM8GwDl2vuWimS5d4fig+pqWqzmDO2K\\/gjUrKyCYKxtwZtxDzU6M\\/DDOxzCVhC4em6j\\/P35tXqjrYqcVfwqKrno3Y\\/WxBcz+7KzuXJu5XsS6Za0VcnejtG4lytlQvFV+TgUuy46+XgVAF2USMsuDGezu8OOvu4mvWGNUGHiJuNiTOvGKUo\\/ir\\/GWUjDaiOyfe1YueuR9UCl4AwH3yyI+Z4CYlNVeqPz8DDLV+AVEt1QqPTKx1qycu6w7dLV2a\\/aFz0RQ1xsjELwCIO\\/HDCg3TlwFyCFUFW5UaaONbqU4TRqTShl3bCkRh6bm8EiaAOaAxIH6bymu92EqGGTVFAODxsplUkbSksZRrvgdOQqgYyfOXMyyJOvOW1pn+zGAlm0MiZXAWTtLUBSoiaKpkwG7jDo3WHmdxJSvhPH4\\/0di9Q8htdm+ISDaYSQFKBMmBAUAIGPoAbiqIozwAgOqEghZ3pI3qHSuStntE7KWuvccCloFnBcs3nndlfPxS4Qq2hVTs59VxspDjqkEiaE9KsgxnEH0CkdnhrZ1BqVDWg66f3M1emmjBd7pbMtJVOHLJT42L3yIjKTznY2yhwYoMfUciSHeanrkh+Av3OXsws\\/C\\/SXzfnsg3MK86KvLCJbmtfASOh1eJOWEGtpRPYeHvKajmyC5xavlJG1lcAHToFZ4Qfl+edflW9\\/uxU8u0Xy6qLdLjrAli9W17LgFNma3+GNgDCtC+See56Q3jJzBG03O3Vc+anO1xnTOAaKXKOkt6NTX4YzL74Ga5ewg2EkAIWlTH19ld4koj20AMbFcOPPmxfVTqN2QNMp3XAu5cXnK3H\\/fGbUwespOJw9ncdqS86vStEuv1T1W6gbs1GZyPz3RDyn18OIyGtkVOfD625La2RjFFLenFN3sYY0Trem9NPMkHqVAVu4pVTTg2pi7hN07i+vNYO0gHAlW8dZ3wU7AzxUH5ZRogYx4tH6bsQIvw7tVc3L4jKduhNTE3Mo4u8Qm5NPf\\/pjUEmbrmzvfTVeDgV21MrkWxW48sNL3guF54rOpFyILtQVV1TKkGH18ijcRb9\\/O04mnNjFEHkTdEzZ7MqU86Oz3F+J4FygMbgJX1zSJD+4d7b8bfUWM3TEYgmCUVAIGP1FH6KeyuIpUqEoh1cX5EffSkrT4J1m06D7mEGjpcnXauyzSFSFBHQAOSxZ5SvQmXxkaUzmvR5S0uHQMV5E5Jj07qzS1koK6mRpH6TKyXrwOBcMdEPaU63VQ6o7DD4e3hNYApgDqO0Gt2MSJELCas+\\/4ofyg1\\/MB2Rkk7rqJXAIPIn99s1nu+SHNx0hBQjd+JN7gKDpVWXqQCXPmqiK7qRRuyby0PJEWp2u1OESwLcwiUS6W5cyGMu2DD3ep0h3donewRBg0v3t\\/bJ9W1T99YooLr1BVMeFMJu+UM7ukp7OVsPwJuwtm\\/kfUVlS7uHmGYjSUHsfcbrJtgGlXT6nm+MfSOD05KxMRs55xI1GiyTYqnU9oJAyKHu4vLKhUR58eaOOVRrxHiv79uorcu66ZvVGOWPSNKg3J+To4F\\/kWigTfAJZ5uv4vr3sWCNKegqG5pSuSatfxeBOczgazeKsdIT8Aw4jKlrr3E69F0rRzOf0DFz6sjfqjO\\/sCZrUDZbax+46m82+N4gUYhth26b6l0RrPPpoRgfK2srdz9PUXjyjj2IbyxjSVuDTh79zwwUDJT0PamESoZLNlnyyDZreND69XoM2558UqHn11TVApeyQJcs2yuatHeBexVBb7E\\/7raC\\/m3VINuUgKjwkieZMBHdO8qFDPQqM9eIamZLYWpS4U1u3+JWJLq7qNWFitlaz2ia8D5b3pu+LNuoJUU8Cfr2tLacZArurXT1dmm2Q2sPfyUtRc06vuXep\\/fRFf1e7lzav85kRDzr\\/2gf44Q+f1ev87ne\\/KldfdTFk8I+VMcMBK7xmjGYDvHZTQ5mM5dJLpwH9dIH+nXM+iwjSG5ktCUbky23z3qFp47v9cUCRrm7wUAkdeYGsgzrunfctgsaHqLeBF6dMAapX2tvez+fOtM8uTIt109TIm1KDxjxO0Fw2r3gWqurPQMexqXKXpoi891lPQgv2iiwxL\\/QQyOpJUgf9yMQW8KOenyGbel7B5aChQURBmlcK1+ugI5iZCSiLuUbMSUedIp2f+\\/t12WzcsEu6O1PQseQYASxmnxGJrfIaffFsLiQ3fOxi+dkPv6TIlKLTTVzXGZDP\\/2ywXHPlaLn4jJMQeVcggK6WEHZIIWbWRQ02cD3AAf6Cw4jOltKmdjAOukJDsPGHy4oNWVmM1novmzmobYvgpLV39BtMEzukOMW9AWcEAQuxYtq7X14CA8CMA7RNvOK3WMdcweUXGhZ53Dj2uEGjSmdcRWcp5b2mtGgotOkmiAZN8hBHoyyOXbQdphSxNxrkIyPvkU+eCLHXzu3Sub0oh2GIF6QOUXePOujsDZj0+rIjVsiHMitk8YuIeFsT8PNDGQGdm4r+rO67dhmnu7Mhv9XpcTpwpZyNzgFH2MxBoDhxJuftfXPoV6dcrx0Fv4sQuQP8oF7+3\\/72lLz4srjuof5yIOLbfJTLVDNy2RqkvDOUBSNAo50YfUKmFUYe0utCGcu7SqZxYCIe27z33LMVNP5VrktLOQ50P4w69aN1T6tGLEUfFVzRAK356PfG30XEyS233KIq1gTgKnMdEamtr01u+\\/1zmPf8FboaK\\/T+sP6MOCML0yUFeACiOJlE3p1BMt9iq5r1D3VjbvnOAunsMp5sRN6QA8b5Ec823RRluiasJctb3O\\/VhzulyFh1AMOhozLcnu5ORLqdcHndhnlYUV2WWNaqt6DPUQJwtHHs1y6+eATmsOU1o2V\\/5xUzZ1JMR1TnENR8hzzS7UQ7\\/ud3b5LWveZg1G4keUyJlIDQLPn9eOg2veQGYvPA6jfazed1jCEomZ3O0TsmK6cgyp03EYsWE+QUvoGmyHFfVLVBWDMoULgaepWoK9tiYfn1wt3onXJzYygdXq0HXzhV5QwP7cAbnU6cninH3aVfRVf6TV2qDa9Ouf+RO+SUs2Y4Yh4NWnv54ElQVRkwuT+Kx1u+9VU4Fm2Tv99zl1oqR6nDAoJgDEXTo2CJP4+9f9qMEFKqc2XQYJaneyGa2icByJzRKSZA75wMUknAZtJJRIT+ZvnV756RJUD8xDmk5yJOenTeUkSUXbt2k9p7F4HU8XCAKSZyRztiyDa8+8ED9b71GMv9V1PbFDxpt8YxUbDB6QimzZPnjefvLjpdQacm6vIkdXEFk8PFxBqI36Z6tYbk21gAf4LXN0Ed\\/N6U1DUE5Zjh3XLzdafK1Ia1Eu\\/skyFgZXBNxKt26Pd\\/eHqHBJCtfw4aNwHiejG70eYXPC9Ya\\/flbAmaN94RDqKz+Kb5nFOzhXKlnoPzT0FFxPS\\/PzcdfeBa95Z4ZOVzyHwyvT\\/E3wFakTfddJPWKITd2C5kwcHekSPmcxosM2cOxmnfgfrHnPY6c\\/I4fnBi3HQYQROoj1auBDVDB9po\\/edTZp\\/lS5od+\\/OhDVb8KLlUv4Igjc9bdowjFKb645q+hAFqZld8xowZ8pc7\\/+hGez\\/CWjGW1NtBaNyCZVFZt\\/JBGYoTu6aBnn34E\\/U8Jc1V8i\\/OTYMRClSrViCybe1xgpiDCPZwVqeSF0XMtV6AQ88O4BhHOlTyvObbVpms+D440XXGVjSdYK8VWyg6yP4ckSdp\\/Y8UBr7LlmdgjfaUHAP43JXnhGHkYQ5gpuFIBLSDeOyx9RJ5tgeRHO\\/RNnSUfxksGZz8\\/+DjgDZdFq6hZFyHIjU4lZNm5xVQAIN4yeKf5gzZt6kpLCpi1qxZ6oRDY\\/oHH3zQRcST0aviQHTURDQaBNTGScf0S7i3GiTvfjhyotWOzh1FgPOBnB5ZfEBFfGHjzmb5j7tzsl32opu6xKF4hDXtiOFU9KCWCmZs9lOpvLhosM2VrTMhD2pQZEIAP9rauUPuuv82ueySTwDniOkjfwDd1bDDv0n3x0BcqJVPfeY68VfE5dvfvwUpVA9q0R5NFTlH7M8zloWl11srq3Yguu7wO7qRBbMCvaZ7aRWXqkP9KkOU01oqqIq6CqHzGlP7LZuWAzXxR\\/nxf9ysdXQB98uP64km+0231\\/M\\/lXDe\\/6GyGPi8MtL7lphG8XTv82Pe0s9ra9HJYDB\\/4xoI+bdrkwcsOiCL6iUT2uX4qhtbZk91hfRDRwOwVbkXzacVsTqJ10yWTxzfIcGaTZqQEN\\/aHytKS6NXPo6u+aJ16F5DJ3U5\\/nmrG+SrHLl4v\\/oD+x2EespZ4j73bdQ4ZWt\\/KfKxJFE9VDkkh9UB1XSuboQa1\\/sc+WW\\/KvJyw+Vyb1\\/T2VnLRcCNsYHCzcdPq+3BG8io53E0PUaONIxo\\/i5PmdCrz+d1hGNMRODPE0WyN7bXMKpdy968e\\/x6Pd79cuqkhos2KvAWf\\/3rX2uE12tns4WDNCcCh9hSZVMHz\\/kTn\\/gEZpbPyxe\\/8VmpG1phZAbyZt7Ijl48G9fXLjhSOnpx3pLbka3PrIqaYg0tKc1h1dsUg1Ze\\/DeqWvuDITMZxc+Ggu99947vj9KAtqtKlYAM+H6uBqBDPi32J6g47O75PXt6FU1D1A3rWgfSi1rYDKg\\/9KEmfPqg2nwVPAiHKzvfEll5fw8Fg+I92XRFksK8XGgOopUqO4g+PrR0PblSB+itrIQsDpD\\/xtEDZebsAJLmFxaupCgUBZnmVI788ksnoPuXUQtl6utFgDPMpEpy4v6QQS9EoK9GK6QIybA0gsg45RuPS4IagfrIF+uw7MfhOsfBoqsfTO1+aQZUrCFRJ8NwAE4Psh\\/XhdeAzXJWSwZZCvPI6667UZa\\/ARcYYjyDFQqkLnrCWrvpWwamsIBoNXzsKMwSfyEP3\\/esnH\\/BhTC1COtMEl5BOBiAUBHMroC1jED1S7x7VHXS5+vSOR8\\/PWC\\/5zE3zBWrjC+4sgkwQvHQ3pcnC7IA1Jyx\\/m0SjWPeqfoffN9VMmLsiLcm6XpsYuN1HzubXx6jd617gB6CRPf7NGpRYyNskvFwVenHbMRjhOON8NTq79YBuM9A\\/NT3oA5A7kHA0XpMAKwOAFvKe5qegA7yaKlC5A7y3jJrSOQU68WSMI+1tX5bRO7ZPVie7YY1Ncck+PkaT0aGgHjJZTdzxjAJ5JbKly5vlH9eK\\/LZCVgtVQAdhBK4LH3Y+ntVOt2XU21Vj\\/PuQ7j71apO7MwYnMlG0BFHoptSXiLvv03ndigdpLzVgaysCLnoEW4ui4BgnUXlMEsC9DsKyp\\/73OfAIh71JkthfgQAErazMCpj0dvgH\\/\\/AAB2znEyvQZeo9oqOGMxlcI\\/Tw3v16kRJlzLvvEt+8z4NHtXlwJMYMTwszY3N2GiVctxRPvn616+S2ccPBy40YDz1qMeB9\\/AUtPIZyfa2d70lf8y66fgVpIUa9OiZWqdSXerKK66UoRi15FxlLnF9rrXhljO1ThC1TLFgYF1VldWGcVHm0iMOu5nvlTUdlb+oaK1ebAFzr3h47Z+uZ1GjPt+fYjQLAz3vLCQmhwv1BEo5GhBeOEgi5rrKusd+v2eg\\/oyTXHz82gtRe07QupauuORd8nttTW+947xh09Fet2ud3HX3Bp0BVxhUnjv+5e\\/53e92oGZfr\\/9+1FHTwFAY7j5jj75e0RUnsGYXdqFXotPnHkpF50byvRPRw81qM5j3W00X0DZgxtlsGNoCERHAek4nDHCY8\\/4i5BYs\\/Mjyj3iDxwLaT43+6667DvSfq8VSVZhKcGZnXXKywGqqfxq8jxa9tkzWvZSWc6bwUO2EHqWpyKu1a2ok0YqFkCpkpeCbwBLouCN75OmVfMhAVENiOgQEzBB8\\/RikqUfO6JetoHiT+Mn50AlTUjKx6g204dG+x8JqHvt3mfL1Fvnhz7Py3AvMiOoBu4L\\/Hi5o6dLn5PKPzJE7\\/nS\\/DGsehdqrQhe8D\\/OzBNKnYKhO5d0qPRTahfccfNkvueBiueS8i6WrI4PxwxJE5D6ApLcqMLkH10EJ9ZrKkTJm5DR55qklsuyNZUgXk+jqdujsMYLTWnuBuayue5qccDDO0eHO3TtkxvTZzvhE5Otf+TIaMW370eUwdmU+jyGF0vrKa8CIGqmI02crv6vTIfZCrYtCunm6uOos08wpvf60Vhh0TkrpgzlM5e8yvbvw7HrlktkiN125TB4DYnbzEjY4t8k11w6RiYPGw2QGcLl2UJbQEY0Gd6nHBZiVeE3MXHOtsmftJOk+aqWMCBtkSRyCsrfPHyMPLeuS1fmxakk9c\\/cPpR7R78tglPz1njTGL1Tcpg5qlfQleOG4Poxa\\/FgWx45iLbxD1003NHVymaBK+flQa4eUfI3rr02aGXPufbbpLEbRh42ST\\/Sp+rE9SWoqa6SnP+oKulAD5PjjjwfnbY7+SX1BG9VsbcjNyL\\/bfNxoXhT1wEmDwa2Cn7h\\/1B+JRotALmDMAOgXFfKsWV8BqWYG0BFu3tmz+2XdAxQXDUp\\/GUDmyCM98uWrp4AJDpGaCqQ3YdA0IBoUiMM6GAPllhakuaCiZBg5cRI3N1s5uQpHW7moxiYLF6xRi6SH7gNwtHYYrsuvY+Py2aMxL\\/VJeU+jsTGodatyTjFyUDcasL69HNyB1MsH\\/fFrcvA9+LLMffZOqUNrM4p2po2IRlG6oLWmpTBSu+OkE87G9zaDYb9EXWOzmdx+cSJtVFOXXE03TerITcUNd\\/LJJyG7eElrs7R2GkMQ\\/4VPXBbGGpEqKKOlXd9Ab1Hcjc9oxjklvw7ivf4eHjD8uB56kjOOmiL\\/+P1D4nxJ72\\/UBSZDlBj2XM34ncyOiKFNsoKha05dk7LrGRDXr9+ibrg3fhFnLK77nHOOlVcWLZYNqzj2Qffb4tt8HtVRYfC\\/8caPyd9vvxNKzQBHJPv1d4VBwPbiAPcUnV+ffp92L4vevM63CoRWFJmv06\\/ZeBd0p7v1VX2o99iVZESj5JyllzCqUbSTf6cUgnWmYVQkjZ88MI2MTgNChbnyRY0yXZ7j5NmtC+XYEQUZVOVkt0ljTZXBPCmL4itU6ZGjp3lUQbgIFkFijUG8XHMSvAWunyiDE9Cl7Ab2MmrSD2ZrnHdVRM2APgvaTwi5VFO6TT5xDuBc\\/0KHLL4DvbcAKq8sbeY0lVm1ZLWccfpJ8jzo6dU1Y3RW56f2JOZVPkRc0f6AU9Oio1f0pRyEIGZxOIkLuRrl9zHcUsLDG8wplrB5Rrf89okbpPDhnfLQA3NxMCDWpfLqkUNqD9PubC5r0lEf5TLuly98\\/ha9ptWrFuA6wLLANeQ9hX1QJwNRKqa2LqgmpM22uHhJeeTe+wDGkhOGLJfnHV0S42WA9D\\/bbzSakmYKE3B+Jq8UnFoEUBwKfEEob00bG5YPtYyXhs6YfHz2FpmGH2iZ2Cw\\/+e1zsnDZEarklq9Z7aDIDSigLt6LWaqa0eLfADbAxkxgw8R98IoIjpHpQ1+UjQC9wDgKneicHPMffvnlZ2+UU7PPye3n1MrZb\\/SBSUY5jQYcFqzrEfWBWmqpJpdyC5yh6mBm2iX3PhORjXsgEZGP4iBBk66RxOeiwSUF393N530H4DoVeaFWUBJHbhBvcMqkKTLxiMny8U9dp57gdBqlQhbVlL773e\\/C9+BcnWUxLeCJzA3HdFIbHtg4Q4cOLSPKmj\\/r6+odvlvRiZxo+tb4y0XB3E5oMBhwo+XMmYfJVVcdCZBxhR4Gw4cbW6Oiw65m1OTJ7IIX8Av9TqTq709rbcLO2JlnQgsloIAvmBKGtZ7h2mWPYeuWnXLllVfK0\\/Dqs8P+np64o9\\/p3KZc3q2h+tP9DmOhYKJ4ujTrjCViGkFYD9aGaoHW+I2cMPsEfE\\/erXFdyy6P121m7oFmCl1+br75Fj35c\\/mc7C8ncl+Cq1UhgCA17t9IjVAkGXtKlg563yZPrEEn2ev+jH1WZHzn1FoLBxcO3ZFoOfN5cA2MOXyYXHYFZctfkWXL+krMkVzZzDprkCnUgkWSoqgn3qdQyOMCKkaPbhCQW+Tyf79Ekj0ZaYc4LN83O9YT4a578slHqn89\\/0dfe4vZJdqQjjzMvC68cILccMMNct4Zx6lt8uTJLcrcT+RlAEj\\/\\/RXpPKUHy6FwEzTiv\\/qFr2kR\\/\\/jmeSqc87WvfU2bJfxv1mpMFRjB7AaxtHc70BZHmIffw+9NQoyEQOdob5cxcQJidt7q5fKhOVNlXCOkGjybzLQi4wiIRjp1ZBBH7h9Aqljn3ShnYsLQc57gAMDmRY1YXz0BYjhv6Cmd72O3DidhoB7DV6DTMX+iuQccrIQGMkX4I0S7MnLdv1XLqKlR+Y\\/foh7oJuOhwZH\\/7tbVuGTJIrngvHNlePNUtVu6+Mrz5bQzToC\\/+GBnURd1XoWqUgmmBUcDTet+XLcPbbYs2K71lcaILxM3mNPmQTl58oWH5bgZH4BK2kYM+vv0\\/WWs1zeUzgrAQgWgdbn09WWyYvkyqaDQmSJUoaRWLOwXOKFQzA2AINJ4ZdbMo2ADt0mye+MyHfdwEO5LCzbf4DE4iJoHS3PLSfLM\\/KQ88i\\/A05AekwXvg4tQvkhTgR0GpYSX7dqAaR\\/EO+vqqmUNUtHXtmXkvxfWYFaJKW9hhRDQk89VCacGNrJ4Wa8i9ejG83oYiJULcBAdjVoxkodv4eA9cv6xOT0Ejz76cakHcP2vz3llITbZa6kYom1OJh+elycX9mKu12uOCXbYMaP1QNmtsq9J\\/D0LlJ0ycSjU4aA8AIlLGTeuXSaNOUIeh+nIHuqf6r3b8z6s6exPEywMUCAJrBRx2V1sdVFDZvMkFVtJPRF6bbOmmzZtmkY1e8ryNLS6JqzfjC+baZD4nDomgwIuj5HE44+vksOvqlHlZ\\/WjdiyLLOSOP8MISvoM9\\/LFF0+Wk07qkCp455IN3BDG8vcbV9RUwuhmsg4MwciEv8PtKEI6oQI08jgW56RJYWArj5F\\/vZaRuY93aSc1b0WKHbjaro5dsmfeHnlk3j+lDqTcaTOmmkL\\/xONlb2eHVNRWy\\/Rp09U2ipGKPxNgO49dz0pz6KSBXgnVRtyBORn0dP08+7QzoPnZa9aCZ6CJOP33PM41KE5BcvvlH2eB5bZZaZFFLS2VuF8noePfKS2DGgFXg430oFoJ1SHFRP75yqLN8sDc+2X5KmbQYOyjYVFAQZe1uFHndYgTZQRubp6vc9iduzpRbgC0HRPXhyKtIk+4fl+lgiDMIYDMhyc5XpPcQwrSnnhJGNE\\/heZTDpEqhPlcpXhRssycuUP+9DT1apJogpkaegV0\\/I1XPTMB1NSsXekXiNeeO3eBzLhFVK2gtTuh0oes9SCrI4NmDZLzz50i656OG8D0+y3SZQhJyvPNGALHDijj\\/vGff3JrMW1s+MwMjXUb08yPfOQjuvmsdfC+ZotWl5EPSCXOMIfKo2sXUokNdDZxAhLk+timqHww3yzTyUnDg05GevU1Q0SPYF7VUCQOM6kzI6YJVbl2gdWYxMO9QJ5A2Rnf1k8fuZxxGK3E0klCbzJbVanpXQrzoCZeZ9LkGHGg4oew69r8spz1IVhggemObFKeBs9rE2rx7V1OyQRWdBJ4wCK6Yh1ATyx6foEse+El6WoxB9DZR5+p9ry+yF5ddbnCEFMH0eeKbWvK5tVFJFow8gBVUqnp1JSJI4F0uUa+9a1vmUgUtPJv8QEiQOIA63NuvubUk14TQqod5EjMOxBYroN7MLHT+aCiC75\\/RkwuHHcvc0WkZ5izhRV8owsz2j1C1jw1VJauA2OfzR9NUTFXRDSpTtToZo\\/imgOgTcwenJTzZ3ZIBMKt1WhKfWn+kbI5t1IqCwasnBLjitNArCNmvNl8TptV6aA9cw6H9YBHHlm1WkZPD8u\\/jUyZDARs+\\/pqCknhoNzGtma1vt5vn++Q2IiAbNo1BtFzK2QfRFXcKtIjDRDcv1mexiV\\/KT0HLI9lMrniOamCf2mfZwxk97dK5eEvybmTdsp\\/vcQShHIi3reprgqHPtLxpLQ2wLaemTx5so4EGAkuvvhiWGmdr3w0biRGQjZUqEvCDh6jETdhuUQcmyyMmlEVjxw4T7OXyn29dSusboZb1x47RGchz\\/aZ6coVLOs6n3dVtYqeEgM56TCQAtSixEA7j5\\/l9RTRtInF+qUezaFoNC01g83AnjhLrrPqah8wgCBoDpsgJ9SOlGcXLQHT4g2DKfQQxVJ0ES2aCiZNBCBW8q677pJrrv+AcYvxmPcSsQACnvyYVYXCobK61hRLlFtnNLakyoMhi+7O4zwDwZJU6+L9zFGUNmg6f+ybMWsgs2HDhqTZ1gaNrs+lmDKdTb7nEOU24HxJdrgyrvEtCxcWZe3yle7ozr8fkdiD7mcRBy+WDbwxeuWyy51fR1hdDzKjqgS4kSnddKzhKGXzn\\/85D00njlTKQMz4n3ZTQ+aA4XsYWkvl5ijWKyLj9ohGPrIzxo8fi2e8Rfr65V1VYfEf+MQgq6kgF8FZUBBlDccIxQ1DzUAObefOnaszKG4m1mssZCnm85WvfEU3JdNPO5cj04CLLGo1FDLWLbBoQpbPdE5A6paOLqhdemMKFcn4Ci6wlvOrQNFsuu7KnH69vicMQAKaIcm4w3r2Ogs6rfZKe\\/NQ2cJmyvUbq+MR6YCqEecQISpwJuR6ER1R99DEJwddDq8fkLTD2uWVte3yKmhNm\\/dORlNlBDzUd6q2X10mofjGKHkDFajTUsBfoj2WwvH52c98Tl54ahkGuij4zx0iYyZPQLkxVt9hBr08LtoG+ucBi5ip9Wvk531REDfuYYnS9PabzuOka3ZvpZ0I6AM2VSU9vVkHgVaPTir1V2IyCeCSlnEYXGP0EsTMMYz73Y+Unq5LHmhwdvZFBca7MhqrphcoHmUM9HuVoZ9BnZYuGr9AcrJnASPZVLsN2cpxcBtaRBFQ7fzgyeCAK7gYzm5furT5CaQtmFS7orBUGmoi0oblECvMkhcXbpPZp3iR7rfKyAk++fPDx8jd25+WfGWH8SNP4CFiyBr0soGCxhwKd+ZhyfB2Bc3TlAlWE5jX+mXHHsjlwzgx0lArNSNrpQKlSnJPURohb\\/\\/h84fC870VHdnCQe89vuNNxw1mGcqsxTge4IbhgmC3iv9NdIiLMCFaALuAX\\/vJT36i3TmODuhWqh0zRDhVTHa+N+t0\\/exsSlxWgqPjmM26VnMGsmhVmjwDTFlU475Y3qXzuIAaRZv4jCJzGmTWooNxtCpcVbWcC3p1TuUPFtS0gl\\/v6hH1H8hUjZG9LzfJ1s1tGpkpxZDvLoGHFQweLjm\\/ctZ1z9x75J9z\\/ympW\\/bK4UcPk9mnf16u+vePyOGTq0upYVUFrivvXj\\/vta2P36n82z4AU2y4vIvgmDKlFs8AzZ6+OEYBpvCyszcPilf6IxwzuUuGThgrx541Aux2NDAWjJB\\/Pv6I7NjbZrwEsYeGNrTAvzDqSpB3dckAnmWhTKvzf7k06Y4m4ZrqV5uqfx\\/VjK7nXpmKUcbGjZAyvPPpkm6K01uqrqpBqZB0syd2ctPOGs1kTLeYys0vvLRCngdlqm5Ir5xzfgQRb6xMwI5kZGa25vO1vv9qOmuSR3o9i12mjPbk5eLgZuTCsJFwX3kG\\/gz\\/Tm1BRkie5vxem27qayFyBbWNkiplz2hJs\\/jesgPNln7M50JtiDxFZ0CLBUIpBUfQqNqRJc8D35hXqr9R861gd5OecmyPA9jXiAjUx8E8VYVDTm2E76f+JEo82CcbFeVoeojpsgba0S4PyGhodAwBWzk\\/fqugcScLWr0KeM7iFKelQD5drxfQlKylywFOfMy3qrKQ1+tSuRcPVLK2rkjg3n0Duo+3yBNP3SdzjjoRLqFR+LfXuCwM3k+OWWjNRSD1\\/krA+XQDo1lSNCkqGfWabuUMJzxjVauLppfKbP3yY7DI0ZRIAHAa9fOQ9AmlW\\/xIMQvIMQ8bl8TwviDNQwDvh+bLG29UYGzyguzuSyLjIKoRyCSkfZdc1C5zmgMALe\\/C8woakAEU2Ljy650jqY86NDypFL\\/pc5eiB6pgaifv+Dl0kf+Inf\\/Eoh654AOjUS\\/3yysLOuT16GxRs77ifCdK1mDswhy\\/R+XzyeZSnHvAMGKLbLhBbnpHDHkoZg6Pr+iXowrjxbekTc49c5AM9\\/YBqNAnDduywpIx7vmfKAeFsoh3YFHP+05qOvUMcIbetu1fLvvGDuWYMWP0v5lWls+IqCtCVIfRPTENFjKlXSlwdJ4KxUKJqucpRajW1j1lTqPlAP3igOaC\\/SzXIxkwCHTqI34Q5cJ\\/TieMl4H9Vv7JgMUDhiyDRx9NAgUf1Yhz1FF1csEFjUivMbcaMsy9zHRCXLaAxfnpLC5WMhjiGCSRSZjBF7qWX\\/\\/611XxmBtOnPdS3mziQWUB5AdFQq9sUTGtnQpy8MSJE13IXvnv5n\\/zkOXBOH68T9\\/a+vWd8pe\\/7MA4JmlmnU7RxNs6dep4XQdcEqzdx40b5g4Bc7J\\/9ZJqgFrMLP5jGzYDMyGuI1qq6YbLJq0bsqsMriLguTL1MKXXmwwmg+bQ3LmroZY9ROqhvcnXY1bFQ7+XeqV4Sa5XulC9LwHPJWqNzxXWKR+28utnwJlx3rx56A49pfXd2Wef7Q6zKavNRbxs2TJV6eIHB81WwtqKjaQ9CqpXZWNAFKC27FN9fG8oplcfID41bUq+oo86KkDe4eZXcz3jk00AZI7wKgCury4mHU3d0tvYLf01MemGMUesrkK2oNyL+yF0Gpkk3BdxRIciiumGcI3q21eEh8quVKP85umi3ILG3vU\\/HCWt\\/iYMZntlWqRLbj4zKl+culPGcgVEGsyk10Mqew8xOpgppqEgLQryHY8HejhSzlljUjISCBR\\/F7h4cI5dM2+LPP63l6QvgBoymHZ5hby3bG2rDLnjArq\\/VlVeRcHmDU+PQz4PVVyS+qn1U5ZRr1daAl3ymTk4JGu2OWk3cK2AyQxBMVcJSnY17kU9myIp6JsgMj2LQPf0OsguxuulAzCqDGZtHni8TUIt\\/GuYcc6q3iFdWdTnYPTnB6WlPbSbubh+Zp2RXMZL6+Gkeut5qBNTxOwOnxEntcwiAsfyRn8FXRN95jWojaugxB3dxgW4DDcUQsOIaMNUtiWjbIlw0Ajb5ooj8M5HqJuRFpq4nhj0bB5AedkRHibNU+plbcdK8ddhVotaXdloYKsfP6xSzhr97mFK3tFPl8tzGw+1iCtwyqjHr9PxhBqN1IacPXs2NC4fUw7YF7\\/4RV1A3ISf+tSndCGxUTB16lSt9\\/haNipZvQxxGAeMsOwi8nd5vR43ktk6rpyW5pK8PSU6mjUA5X9rkEH4AREAB8MqvYbqatMlDASMUFJvr2nsPPzwK\\/LYv+Lao9u8d7s88sguzHgqjHchNvf5558sJx3doogXGdDdI94655zeplb87nevlltvPQ8NpcFyxJQjFMnBA+yOO+5wPRcsWNzO08qbKAfTBCSE2VsIg8tZs44rKZF5HJSPRjhxywYFouP5UsWah2U8EXcl2Pg\\/RrVTT63T743Hs+gIFjQbArBEFLrk8BiL+xWIPaVIpR4G4vhT7FFtUf29waBu4ryUFAFKQmhFM6\\/Miuv0xNfk\\/edzJeRw\\/Xo6Cu\\/SNVCLxlUWKU0XupunnTbz\\/VnTWbykFrC42SSY8u9s51uhTv7Jgfk555zjUHECOngl5IabjmOERx55RIfW3HD8IPOAX6NdsI5rXDkIpAI+Ds7Xi7eCMpgGbhXOoa7ECeyrgYYkXHGa\\/IY\\/l4+wzQ8obXa0Ij+8vtWytY+pKXzrWofLeihsBRtrpeXI0fKHxXdK49I6mfPSaPnCdTtkWrUj\\/cH1NKxant+ckVvnIlpWoz5zZAG+9SwEaofPlo8ftwqNuDYZU\\/ui\\/PHTGLL+AzUnAvfrQNR34bp7tE4MQfFrkDSgtf3oZzbKyMBTkothsaOQv2kPIkigoI6w8198Wla+sgadv6P0OLQHGBsoFt7Ge7h\\/Entel4Vuax6zFM0h4lcgNppEeC4fu7xCKvNr8TvAyC8aemBfuCAJUEeCTeY6aoE4Hwxvgq49qNzaaHyLdHMnOTdGqHdoRVaOOhZ+841XyCuo8X9730g9xD590wzZGgTUw9utcJe+pHNdLNooh09dmwLpPqaUiIpJ0wfBty4cisv2pEFFQ89ImuAMlUEnurV9G00tDIHYSVnByYezb1mdBb1NdWOj2DGFh8Uw2XdB4eCRl7JyzOGj1KenjyLcUM1ehXniBDjcBnJrZM5oL9LMFqzldnNIe41t9gBalBQP\\/abjKcwNwrqM8C92H3liEC\\/H+oMp0csvv6wbj3\\/Suqn8g\\/UBawhy6uxQnKc6X4fKWsuWLUHXq0c3HLmbZBlkUR1XoY+fBoaR6y7iSKkH8kSrFNQLwRgsiBI72W3rbU3q67K+4M\\/ceeceWbUTBFLczDaO0QBYJmeLKe6ClQvkpryp4fhA1C230TDYG2HB1UnIO3FS+MVZtNR\\/\\/stnpOkKsMUvg15jd5+Doj9J1rU1AAQ9Tx57BYN3jiOi6HyiczntmOPAH4zr9XjBln700RQgYLmSrDcIdd\\/5znfk3nvvheBqRN8b72kj\\/PFsVnGw5nSWyT5xgl8bNT4cStzXLM0YHOowqG9rAzCgskxOHt\\/Q0FCJDiA257I+l63N12JEHD26XjObX\\/xivWzC5iL+8Wc\\/26zOtBrAmR7jXhYtu5tRHJsWiFY5\\/rhZ8vKi16QShNn+VFwuu\\/REPdh\\/\\/dAqvSjjbot0HKDXPp45YXOxfnxvzupsMjqHDJvfFPIeV9XNx7IlbVS1\\/\\/WvpRJrN\\/bX3FQ6jqkyr08CNmeidD7atq3dKJTnbQfeZwjD71Wk46bhxVKejguWm4UXykKUbdnTTz9dPvrRj2rHjdR7sgfYjmXxatnh9iS3J7gdknODTj9qhsyf\\/6yRni+YE7vCB6oHEBzNIwB6hgMM90AKaUwqNxwqyNWmc5pcAxxjWjUw2nt2gPLSoA9vJ9ZINVL8iefXyKK5UdncTk0hnPVII2Nxg40YUjtUXutZJfVHHSGRXW2YUfXL628cK7c9vkzeoOIsM5oAIGZ9MR0FdGCzfv8ZPLSWk+Xy4+HEl14itbmXZBq+\\/ugwjECGNknHZhMZh3jb5Iaz5mNN9Oh6mP\\/EJ+SPT\\/0JHZqcOZwVjpGRhc+8IB4M5T2NFW4WwRFMefZgD6n\\/3fM7V06dc7VRWN8GtXGZ1k7ih+dUyfRR2yUf69MBv9e5nPYucAPR++rInC6LV1SC57depp04S55dv0zmAQMWjQ52IF+o+YTNlLRs3DZW\\/rUpKEv5lkn3Rj3V0VWl2R3fZh4RzZsLGaUxdEmzwJNOR\\/30jc+PlW0bX5MoRME3p9+QSvzzdWftRmcXDThcq99ptGbQsd4Gxsc2JcDjdADgntMIGk\\/W4xDr6E+p3o0VofIR20qNFWylFE3\\/oDaQxw3oA5KKSgAjKfVOYE2sS7xYG3lABH2w8QrU0PgR5ZLfRLjiPoACj8cjUnwPIh0fOv2vrTqzDjRxQnBTUfmZm48Xx+\\/jhiIOkZ5f3Hj8Pgv74sa13s7chPxebp4zzzxTXlv4CpD5ab3jdJhL5pMOcqWoKs30KO\\/pTsrzQISgfJDzzjtK6vCzPsDHcs4cLohol0AtwGwG4x69nqamsPTEUkhHUWMR7oV8KoxuWGtfK07mnBz2\\/U1yVHUDar0+uXPZM8KxNxUL6OmYQRRXYB8PPDRFOpFq\\/fnPj8ogPNyTTqzVWnDx4hxS5Kh0aH\\/IpHUXXjgaUQID\\/EaoWQGtQUiYmwVmS4XOqXNOldqh9S4mlVGRSmk2vbSivAfjoyHs1wMukVjpdvxUOTto8Ind+O9WQD3uvHO9bMGaXb55g7yB+jUREiNTjR+KQHApnzGQtPnPLhEVzw6UuuuMgmEgCzKg0EyfeIS074KJCMi5jWCPfOErH4HA7G0q29GA1H3WrKB85b82qJpAXd06zA3Tch4O7+eee07qcXLwAGqOcP6w1bXxGY5s9JJLLpL77n8FELSUgU0GzKaz3hMuFtVpiRIve9nFJ8m5x46We+++XSMcH6snYkrI7ZviulZtSulI4eyX9s+7DnhOOuo57Dgy3eEG4icH4EuXLtWbxw1GsPMa6IxTcIa1GjcZzejtv7+5XZyRyy66TG7++s3I83CJKYJ\\/dzvUESL7vbJlTgGLExEO7iwLoTT9ADbUGgxGpwC2dcykCjl2OiQdWsHDS22WHKcDvTPkz79YJuupEIyuWhJ4ocoqNH6ihv1e9G\\/T2Qyz04\\/9sh+KzkG4xkSgJ4Y6jjCYvrw6ekbQNQkDkJjMNUkM8KcEOpMrcRuu+X1Eht1eLR++KI2a9RRpGheTveg4NmDYNAkH0Rc+vA3v2y+PLJssf7h7szzfjZQYlYs31uZ0utGUAWws4d0l0dgWqQmN1YOJjYhy509XAfttOY9OWuV4EhQcrGYRGEyieEbinnzsijqZXrsBvwPd3IjhFQaS8F5I+2Vbf5\\/EcNA88WqXLO5gplYt66FrWsQMz89HhtqaCzvpzACSxdHm3KjYphEwnI4YhFK6V0d0Z8Fp9XffS0jnjs2Aw2GjXBrF4fwHRKM4UsqF0kfpm8JgOX9aD6CENRJsb5bJyJ6uOvUlOXMqnjUjXuJxqaytl3E4EMIdPUJX6suvQiocelDu+PEI+eufRe56CQoo0A0NiNGlSRPbGTBZil5gzhjr7trzHExFj5QvfrZSnpzbD5YBPGC7K6S2bqSsW7QO9dzuEhB830mdNsa8h37T2XEBo5O1EXJn2CSD4uus6\\/hBrhM3Hmu\\/SbBnZa1FxjM3KiOiNZ93NUawsMaOG6cb85+PPuBytSII+bF0Uk8ck7YXFM85ZkyPeNAKfuqZdbKEHnEAJU+C2nYTGiKJHlOnBAHoRfYrK7fjWvMBZ8CfdY0Z84WS1uWePei65bqcNA1pBk5qNk8j7MCB1ZzC\\/zhTIzu6QJUq1F18wN2Zbvn7P1Ly9NPPyIZ8vR6PGfwgZ3wxqJO1t+fkttvWyepd4rgClcSZbbeO7G82mI5oGqv3lD\\/LRpMia5zM4WDUdMQhsARIJp82OiR5KzMS0OfJxdbc7MUz7JAW8BfDDaOkc9sbumJyDp7UBy5RPmqkD9OpQglnTRwp5CT4abRzKsGtM5J39fVBACJgXZ3JaabTjTR\\/PaT39uCeVIb24rrCSCu3SxAbftYsIEUmTMDhjPXRs0nnubthYnLMMT3S1NqCGekFMmTsPdK9u1\\/r3rPPDmLTGe++jNKeTcNDKYYOITAMu7VCFOTXYybr\\/a2orICiQb9G0bqKaoUq8tZanmWhBIYynV0OYQr5925ONyDHLQPo2lrNdjcZ\\/ahpefPNN6uwz89\\/\\/nN3rGAjpQUl20XFDuR\\/\\/uiXEqoerHMaivak8bQrq+ipPFSefh7t\\/twQ8TeNAGcLaV5wkvQEDtP05j7QQX56\\/2DZEz5diaj0nRgDL7ubL22UwyjRkE+YIWoemwa0klSRiP5KzIvqJAGDuLCnRdD4lP4qlgfdYK7v1UjRByBvH8JBH1p\\/1P8oFFoRSZErQusyX90rPc29sktGybIeqFWhRqoAbKwKaVFbbBN4WhfLYwta5EkcAjupXBagXywKd8we+Un\\/PVAkdOutXLrRnYNycMvswI4PyiUQ3xZHRb4hTnxqgDBKB1WUlopoDbox+toXSyU8\\/KrZRqf8Q4iHWwX4iFUyoadORiypkKsRoT5\\/SVHOOROyFmg1+vI4uTCzJGQyRPGU4iDcAzwH3w50Z3fI96ZVySdbKMGAiEOXnYZ6iaM23r4B88+dQ2V4oUkqu+CjjmhUAY+IFfNDshzI\\/vad1A+qkpHoB5DZ4xtGbtsWNNBWS71\\/owwFJrMBVKwhyAS+DT\\/EuTe1y5XNf5XZyUY5Hs+vYe1yOb95s3z3opgMCXQjh8B8FApreSoE+yoceAqWEswVKnEyPPS3buncfKxUYiY5ZQITKjgupXbLkMkVsminka6wEMM3pQ\\/v1XDcFvXli8BCvdQnzUmJVBq7DE3BpgsH5pdccokyyT\\/72c9q1LOy6raxwhOVDZnPf\\/7zeuxY6cf+uOma0RDHwsnY2SqkEio8SYQ5z9wnntiL2dp8BUirhRYkqVlPHn\\/8CBNTfOYYIz4vFAi5knRar7JpUiwNgFTE1N4qv7FeSmXyJVSQ3QMpQ60hsj3nkEgJAma0WrJkCVDx7WVGhaWnGbSDJEgt8Ld86Utfcmdz3\\/zmN3UmZv3leDi9U6N5y6R+9tktatZBkTSem8YyMGOoVewU4hCdNWuUIjjmz+8wpOGUCXMa3ehWhWLZ0lxYYxPgkEw63UQ6H\\/EX4XU3YNPdeqvh1lmgex8wnlQuGzQoCJB8k64nlhvUOFWVthEt+sz5drku6K7LqMwGGn+3nRWzJlTpUajRnXXWZKyZCXLttccBMXRkaecESowVInBau9rkV7\\/6C2Z\\/na4tIbvhXJ+zZ49w6GblEc5jEFKF96h7aeUVCOVizcEHRIAzU0WyCqyxIW8KHyK7b1aOzwJ3ebPYXuYnC2Wmnmy2cKZn50u0uvvUv18p9\\/3lDtmxrQ3FeB6cKugbQptlE27ygp6jxduTlZdeWIxzdYexS8JpmVAcSEG++nfMBr1j5Krj60DLX4LfuRiA5DQQGOAAsn4BVz8bSygVhUgWH8F+SPhJPVMdnqJ1PPC5mDtPxjh8GLpRQWUVpa+chrRbqyfqp2Yp0gOG98KtHln0h+2q4RgsYNbEzkmtYSbT25G\\/tjZpNCkZRZMQ8f3pT3+q944it7arawfj+yWomrey43Ha+kmVs8czhf\\/H3HfA2VWXab+3l+l9Jr0XAiEQCL1LB0HFrthW\\/JRPd3Utq+66+7mi69o+XXft6Co2UFgBUaQIhJIEEkJ6SJ8k0\\/vt9XzP8\\/7P\\/86ZESEyYfwuv8tM7txy7jn\\/9\\/+2530eg+5f3OqXay45E2Hek0JOXm5WGbTwmoItGG+jLDMqkkCZpBdVy8\\/\\/cETW7W\\/U5nMcOjlhl\\/1LG81aBfIrfcXVQLXMqX9algG1n+4f0y29LWOe2xVqkx8DyhX5zTy5ZmVSrpnfC4pBGP+cbunHZnUI+gVsIWWP7JNFeK92hHtpqOyyn8jqZCJOFm14JKZnmEApOi7BbxE5MXp2KUQ7w8ivG2p3yjWnGip2B\\/a+\\/ekm5apOpAk+DyqXzgD1lbKzJAP3\\/rGvdso\\/fWgOptGHcf0TqJxmUM09LGfAuHfiug6gglZiGEpKEuW3qdINOBEZQGQwML1Gxwb3V77yFY2FiRQgpGsRoPfcySz+kgUTjvRs3rxZ2wYc97Hcl\\/R29FTsQ3HSgL0iNthpvIzddSYKC4yP0dt98hP\\/ooqpeQx5cjlxg7rllp9p22x0zBDkaPighNpFE5Tjav3g1t1yVnurrFzMwk8ObYyF0v+LfdK5XRSBUIGrFMtTani+EA+m7YdRjbRKF7zRS5djQJQwFGeeYnXCbQHFjkJNddKAuTU9GId9M8nx6XGj+R40ORvYy0xRTJQDJ4+Sf0i1xCeSsPuR8yKIAJJjsW4UWBpY7eaczkcpfvHiRfKTh80C\\/Z\\/7MLKDz7sWYjCBkEktampyGLcp6Nqpw5qpiZgZSEXBKGytbKqRTkWw9k\\/IiytjTL7xllZPTxZtEfRqZdiSuMBqo8Yi3QhjL+b1nn66U5bDu9Yt5PEElEJx9eoG2QrdBD0pPO8qOVmeiJaZTk9HoyH3CWV2L774Yh1UZVn71ltvVa9lpwtokPR2vLhsIwxixoOLZSGKJJwm53Am34uvZ4jAx+2kgYgpZJQLTWB3fof8\\/Pa7MLr\\/ODB7OZ1cj4TqMWyYMhWAYNnDPJxzs98yqlp+OQUnsr1xWCnciDK5YBE469\\/QLL3fGwAXPopATpuYrlXC5NoOWg5APRR9fX9e0salDf\\/zcm8EhdYbNurgqKnuFUyEgzY6KoqYUxs171ry2eqfu5qK4wbJ82Whdd7FZQeIX\\/RmFUUV2FyqLBi\\/mPOby++ANHNQ1ZaySUQlLUaDIlGzW6e308A9HhpZKl\\/dmJYd3bt0ONiH3MiH2SUeYTriAowdqMziS3\\/yVQvlLBhPvLxXVoGf9B2tZTkKp\\/qRD1VJ8yyfPLJ\\/tRaE+mECyUU+Gah2dL+rKS+RGa1dkq4elEjTIQQaJenqBUP3EFAqDgRDapiTphUgYVSEQmBIQ\\/hecHGoWA9hMjTnDf7WV2J9ICRHy2l5xw2omp6flX\\/\\/9qDsGTKz9tmcQTM79FStebnkrBPkvs07ZMGy2aDlQz4ITC+hflefEZXfoE08wh2GQHiMdlGmIei4oTNRfmVn+oyOOxAxcDfeeKNOgRMh\\/5a3vEUhXmwDcEiV4SQNzlvituERFxKfx\\/cgKxOxmVpJQsDOnVIro8GyZlJBze2i4Cz8oKx7ai2GSZFLoimay6eUdZnkfFa4UJEr+XFXEw5HQQG4SqpDz6PCOCxkyBtBONzRsQB8+DNk73cAuk74lUvDXx6XHzoeHs\\/riUKomDmjRZdCJOChVHix6mJVZbDXTuhbzOvxkOA1rNhoG2ODjACtn\\/O7U\\/hFk9sxCvnpTzfKnTsqE6aw3fL4xmJr6fRm89t09Gi45x6U9I3Hef\\/7LwCe2iezlwJgsG0LKtiBCd6pCjNDxFCO4X9HjgzKrJW1umaqq9GUGRzTSMcgiRxlv\\/IFSgqS4FqyjNQvdu6ZR7MFU9uwFHoZ1fIfP9mloHNd9KimFnODMthX1jYWScYfeOCwrPmbuYiGRvSrkcls1qxuOdBjyss2ONHcTsp\\/nUIKE1t+ORZBaHDf+MY31Ft94AMfUM\\/14x\\/\\/WHM+S\\/Ft6fZ40pinsG\\/HHI4ekEZs+3V8X57sTJm1Nuys6MM5mEW7+spXyaKF0DPIEvvVwCl9xPKYDi5ypKRaOuKNsmZWk1y8NCNnosS8BDtTFIzAWx5bj11xVCg9wHNVA5LRub59cuXyqMymHAFYn8rOEWA8R5VDxYeJZr9\\/uMJxP+7pDAOJY+8+Gb8rpIr3kNuZJbY\\/qR447GsD+3WLMiNz4mc0OIDO0YiZRlFGMMP9nwezJu9WW4AG5+2FWia14DFSfqM2rPcgEypUXLPsVVL8B16Ad5K7lkNk8wFTlpaGA3pnuBlFI+6hXZfI958ibpFAZSZ98DZiCJkKlgYO8JVGvPT91w4A6X8XuLTROhkFnydmCVdBZ+701v3y8F3D8sFPgHU5tgcH9TyVxaDVB0\\/UdwYqh9CuA3uYsoPnG+TgoZzs60rq1M4c9OCqo0OoJOOasJBWMNXDEjhFC1DmyfGQMcWPQQlMorsRGD0e1kMYgN0IimEhpCrRxEPytguH5e9fK3LdyVQqBJohs59P1Lz3D49m5ZGNS2T+alRLE4cwEYJaL95wZniXXLeGencpxQOSgqdISJ8mLzlFyUQKkenN6bgIzj\\/\\/fPVWLKDQ41kKdRoRDYrGyBCJRkb0CvM63v\\/rv\\/5Lf5o5tjodgt2wYYN6P4arnKsL+l1OlFLeNdoqpXj49y9\\/0Z3NKnjmCVE4GRuSk5cuktdc3aGGvv3ZlIKvjxwZ0l4euuA6U1JwZ+tYGeX09\\/OjYRWbyHGLx65dckrHTy+JPa9MThdpHGXCdDanuV4s\\/NL6uorP1BmwfAV3WZmEPw45HTlMmK9lo4WKd+D7RjEBmkBxibyllcZlTl2MspM5xYxxcq6jAfOE5uOjo88ovcIoClVxSKiRAvDJJzqBZrGVXcDYqtGiQZFm65acwgKvu2i2ViNBEif78dmc8EoMwnOuikl9NSOkBApXJj9WrQbEdrbKXRbfn0Vi8buMYeq8bWYTIH5o6OM1V121QlqWOnJgZIcMd7orvzD+fHLD1NdX6ZoqjCGKArXhGWdUS\\/OjQenhgZXGv7Pp\\/01zTmcXBD0aS8Tvete71PAYCrERzuYuYU78MqTc+\\/jHP65AXhrWz3\\/+c309DY3PpYFdffXVmiMSQM08jyKMNS1xV26pQWN13m5885Vy4NAf5Xd\\/+KMkE0aUOoaYvok0evj7quBeuRCbzyw4wouuNQxj\\/djYcvGiUrQ1o+XXh7GUgW1Z2XDwbhlGEu3Hos7rAJfxyKXgkCrX+Ar+Cfmc45MX1KgWV\\/HzT05rsUHzzXbsrMACyFF1niFF2KTLOiahbx3F342GwKAh+bG8msWhCYuIeTI3O6\\/Iyovau6soSm5oIk3ykfIEyoRm9MEampAvoakdAsqEzMwFjvZkamXPhia5d0uXgn+jafM+KtSEEflkcp4uwCrAuppQI\\/7AORhsLUHYBcCBLGB6aDnKYHVWulBZ\\/sQdyJvZyiOGDuxr5TGFP0IPHsbVD2TQADYVXI8OjIbshRyPipRQv6L6RIgBHZQcmLhp81URM6\\/q9zH8NWkLxUtKflYjk4on1dBdxYbGlOK9ES577OigVpE5SeH4uuRktDReB+DEahTVHtgMmFuCCr9RyQ\\/2SFMjBTpTMoQCWyN6i370L89Fv\\/FVGNr96TO8BmYesYDpFrLQIR5DHlk\\/fUbHfIMAZybG5DqhZyPFHkPFtWvXyje\\/+U158sknFYfJ3ZSGxd2QHsiCd+mFaLScQCBahT07hqYMUVmEibt0YJq4Fs3yWQG+TBrtF7\\/8JfnaV3+mzE6kGD\\/15NPlNRdH5YKVAWn2PaI7YyLhuHrmBjVjWK5suufoTs++0nx8zFipSTqPmCqV5g3Hw9O5pTRW9S699FT5t29s0oXCGqkcwyCqzeXsT3o8i0I5VijYi93YC+P1KQAJ7mDIlW0FlZdCMYXRiV+D6bLtsYuPeV6Wx4U2SyGjeWkLclWyvxEkoEpMaJaTro+9SVaqR5XQF4QbjEwCZpiR2hTs23GTLqMSzTZeHdDQ0aqoerMUNidCCJ2FJQH1ph5nc52r6qpaVqRwHPc0RnXWqZxyXwUbXFLuTXIIMleM4z0aQ8ZjnnzyfFl9xWXyH1+9Szq7hqS5ug3GndBjmQvrKxFJVGTtIoTPnyXhLQf0O00slk2zp2OYRy\\/FAgpzjs9+9rOa0918883aa+FP0lfTKGhEXDBPPPFEZS7MollYLrZ\\/Y+vgn\\/\\/5n9X4dFeXvJbbAxXtxIBaH2n2PvaRD8Pr\\/Z1897vflW\\/+27\\/J3p3PSR6QIfa8\\/DjRiEpUQTwWmSH7s23y+KEuGUJScMqq0yAckpfh5rS0r+oBc1cck9vDsn77gKiwgGPg7ErZ7iYKlaTZN4nmwDGnjzwiKrrhNk15obKAqjVhQa2AZ\\/3YBwI4D5tMzbCQRhrBub8BaQ8YnKd9O+ZbgSDwmPmhSrPWCzjwwr6OxeBSISPWGQfWtArTGYMZHa\\/W6WzW7y5ChTE2tB8gN+BIgSutaQaxLgwpUYIq0jzqgoOO0KHRYTTKH4XBKZ5F\\/HXDrLJAnjgpV4AI4OSWlKSA7OYMHq9Vf2SOPLqrWj7+n93SR9BBVc7E0ulmeFUQ+OK9Lj5prsw5JSY7Dg6ixQn2ruI8+dk9BxByQm0JgKMGeJi7tjZquyiXQZUxlgfZ7KDUaqE6r59TAoKIld8CGoQl5JYlsJuV+JWtRl7RQPvKVAgOmcdQHpAL59TK1ufBa5P4jnzhRoC4n2F7AREXng8GBxkE1YAfG3kDve5oQS4Bhvdnd4sczM1yq4imH+zDHCfv0xpeco6ONAwPPfSQ\\/pu7I43PaoazMGJ3aHqy973vfVocIG0DDUxxd+jt2SoUvR\\/nyJjX0WA75rSPL\\/SCK+5HhizEDsRCzpzZrEpADyIUPbJ1K0aIdimhTAuo38DiLQS+c36Ku+COHb3yCMZEHnzgD0jeMd4PD7cPoWUn8H67sBunfGIpgQ0D1iQd9ResQNFrwT2Q8CakNFh+9bpa+MBbzWmPQC30NdLU8ggmxXuwuGNGKRjChtcD4V6NxUSc3949CcgrD2qoWbEr5\\/g1CushhDmSBtkPQemkJ4Q3uuKSs4FpfFK7Kz48HlfqxFHQ0uH8zWxEODzkYjBz2svKlrNamomgGpwjHD9s9PBOOGG5JCANHVLNwbKi8p99tlO2YUQnkWJcV65MbdsEjL0+Rjif\\/zzoHRDiLgOFDqOfp58e1XnHZcsiWEs5eXLDEDzgkBph63lVwkknMqXDuSJnDE1QY3qRQKNSqSXYASmpeub6DvSHERqTb6W53sAVq6o26+fXcj6T6pTcwdFyYq902bIBOfjcRC11+WvkdDQOhpF2ypua4axQsrnNvhwT3re+9a0KbqbnIhcmCy8UEmHx5ZZbblHDJHkRe3v0dqxossDxr\\/\\/6r0BuREw6Bf4MzIaYqiAQ88kMlkEM4RUwjasuOFO+ftvt8qXPfFbWPni7tAwvhGJnk8yOHJZ5wOilCoOYQmiV3djhNsDAfJ1QN8XKbwxWYwQoAkxkr2qOqxFF+irDii+qjux6ubImgi5Lcp7yJkbdmnYL4VXoKORkYXibPPLEOfB0v8Z+npHzQWD12fdkpDZ0N1K7uAz0hOQLvxuVn\\/yRK6NRZQmjBbKf5RWXOaVbOKarI58exKQg1H6AxLjyUng4UNidM2+3dAzUYFQJw8BA4EShXutrVoir7OhbLN8EkUi+ekQTuWEyPxO\\/mR6DwY5BkKVZx6Fo0psPO3L5YjC5FVx2NazToViDbOmDrgCvFzdLyu84KPmDLTqo\\/KQtGPIFGgkDskP1dcBXtmGaY1i291SDiRsurrZdNj\\/9pDx4sNGoHtUWZElqgVTV90pdTRdeX4BBA9uL8mEQ19Kv7o2hsb8yEa94X8fowfvguZwQVZOK2s9rio5JexxhLpA5IRjejCZCDyHVlQTTADaqUsMAhmTBgUl5DHCmzEWF9yoUix55LqOydeazzJ5c8v8VRntoSMROMpwkHwq9GnM65msMFQnpGm92jxssd4\\/vfe97mu+9853vVOiYpe77\\/ve\\/rz+\\/8aX\\/AC7QjPQb8F3IjIxQ29wN+2IQelu5cpnc\\/uufyUdv8slPb\\/2ZbAfG7wMY90AurByZZljWtpSKumNnUIHLYdsMqLJAUPH+hYLzF8sWsXjAXbKQz03YBVnVv\\/76dt2E+N1EOSXZu3orPv2nmjfSszc1teOCj07wTgypfS9FCnksN1Zs4ZX4\\/dogx\\/WBTy0C4xeGiSIoKvR164FGORsDWBtzGOYzB1HUOHhwCzZFx7AHsf8ZMK6C36m1ETn6oF9zYp6t9et3SekCN5cKG86ZEthoOzsRxmIUO1\\/OjSs8OePcwQb\\/yOY\\/xDGR+B0mExfmDhn1EL1EVmcSA+bhnnp7h4CzBdN2ISEnzwxVOG+OJSc2FV98FlOHgFG71SlxwuIaDJNALkeEj4E1hiry7yVXYBjFHzy4eHG9UXAtZaUkf8V5Oi5mejPbX2NzlHAthlcssDAZphGy8c1wkVAx4jT5RX7\\/+9\\/rxDl\\/snVggas8UXw9DXKst1ND0osufY2GM1lQPAUjjl4wR+uAUTUmTtsMgfLgs9\\/6KrhJelDqfkTeC6GKxUFR407HM\\/L0NrYEjMJjFJW1VHZknGKvPFpZGAT4BvKtrnEOvbBmkno6l06cTNDK9lhSGBqHI4smAsZ79eD3Hnly7wnCOt\\/6\\/YNy5PBaWdME9SIM3pbIPwmvADJnSXHHjAzp9kkKloBv6iGmbyAj9dF6uXRpt\\/zDR7MyY+42OboPM4SQDoszGWL\\/E1+P0xRZ8KdsQ9XuYcC9RhBZUAwknms0REWYhwNoQyCngELYiGx4mMOqQHnBUJbMmiHZeBcA4jjcVIukRyA4gujh\\/NNmyv19KQ3xCW\\/RSUQwcmexomNlDkaFkD+2yDMHcC6qU7o5+EHhPjA6IHc\\/VFLFnyiquQSN0xAiMAJekqAvqmpOMWgQ5rFJUoNP2aLdymUIzbRw0ZWKjmFbxhcsFaLa3\\/NBi5zXReI9+rOQd6GDKoJjqBwpa8aoEv156OHR+DIY0k3LWTDQU2aOyNNHNc0zfKLIRouh0eknJrIJPpHZ\\/DfxfDQmGtHnP\\/959WoMLVkl453TuBZlYZEn1niZ47G6yT4df6YHuzTnS4Epp6rBp5i4DEdyAgbVYRmaTa+PSjgxaFF\\/C0oxV8vWTXuFI4jdQ\\/0KdlXa1WBEeUqyBgLvMkWbzVxckiUt8hyj7m0ADeVyqVixDnoCks0yyjnrrBb0nvpVkom40sMDh9VzcJeVeMZMtCu5YnjiKE6pIpE95VsUKGae+3e\\/O4AqHhH6GUXiRwCTcpgQkdV6iMfBPa1WKYH071UoQe3ucZVXUeGtC6Pn+ip8p\\/vUM8x8zeXS0\\/u4DAARxIp0JNKluSGjE+Jsq2a043qgT1ca83CoBDx7luFUCSmFQqbSZ6WYpbYuXe\\/IYydj18KW\\/di0oW\\/u7zTXSKfbnWMiQ1bEjcssXnK7JSyiErANmh0lpbXTMn5XOZgSzla3MBg0kEelTlyEGdDOfreo5x8fwJxuT2ebtDQSMjXzxPP3f0NFkXkaG6A0NHovCjR46fvsICZ\\/0lsy9yOChR6TOaHjCoU8+uxvQehzqjQ3zMAJiOt3DjsGPa\\/BNdUeiD3K1kgbasQfee8X5Z3vv0mOhF0ub8yHUZk0UDyiS9xBDlDb0IywZsC02MIGylDOkH6diwH04HA1iZJRdnR85RcYyQ5p6Vo0C2OFL6eTAnyELPGvveZc6R1+TDejQ7nDYNXKqje47S6\\/XPW\\/Z4Oy4TCm1OEhol2SRAm+rOMyjeq2ufSCrIg6A1MyuvrCgPznTQG5kORamBboxOmqq4UyUZ6bHsr4WNsOx3rQBMuAdXoMHzkD9lbdXpRO7FjJoRSKDuCAgSz86YseF2etCeuKMx6U911fkpNQ4Fg887eQagAQGg22QUx+9MAjxHpnyP98bwNmG2MmL+X5c4U\\/+Lu\\/CIQJGa\\/dUJwpO69DWCczlJET19kvZy9Ly03Xd8qOTf1Sl1XZCknWjoKYioKgyKBDfu2vFgOFSi4Xhjss++zGVdSMJOxDS6SI2b5si663PNaFAiRqXEm8cFl5YcKY\\/atGrh\\/NjamG11DU8H82ZY0c8Lmrh+TeDRwta9PNsQTOm1JoaHphYLaEbaWvOHFAz0Yj+x20pMgKRqGMD3\\/4w2pMzG949w7AqqQWXstdiRWtz33uc6ppRnHF09acpnNlbKjbsrnjKcw5tulGl6UTBWaQjtPEb3zjG8d5OjzojZrqsO60Q8NDdlzbwgon3PLH4GrsXJXPo53AnZFcmCwGcSPZt6+EObLnzSgUnvPc1j5sJIfFpZRUz8IKWijk5fp3VFN8qjcI0GhLJgkeQDrkOIsHLkuz4adh2mce48a3fHkMu7nZ\\/BYubMB1aIP2+d9onywLmWBfg185dDOZkrJhn3deGMW0+kr+BGYK5VXR4Vuew0K+cl4q+pS+iVF6PO6reHmfpo6OnpsCrILoQfZ96V07OnziSl5UtOxfmjjLZduGki0jDMs3Q0YvyytUcGct+TsLgONT+ePE0JzH5PpgK8wgGv+KAiJeAK6hGD8VNAV\\/0ESY+RwNiD+56E5AFeHb3\\/62shSz4ML+nddweaEI1SIahYKRDEXpMdmnYd9OcZ5u3meP2nFqjUGFncpFcABkhI6jfPNbn5P2mVHl3AyiykUoGZdAqkgtbmPwYZLlsEBTMHjPoq+oQ4pZS\\/Tq5gpxN5dIlX2a\\/vt9hsksBO57vageeskzO4Jy21vTGF35MbQAGmVzJx\\/u0OPNUMsA8RzJihYVUNFFXhlG7+vRvT1ahAhT2RXVWQeVxAJxl+WXDu9fDJnSWENRlqRAnEYbu\\/lCC0rmFNo8oseTAoFSCdjB2cMBXYy9TaOYeoGBDu6RduRwkArHc78PLwyqiTqQAXM4LaiOQeoQWlWDuayAe38yLDu7wbaWIBbxPCnOrtOJhcKomf9hFOZDlTGQNmCHvEX4EMMIocCAbzyAYK6FtF31E3pSTTIYbIXGOIwOCIk4+FNiSCFKgQPa2si7SyHGaR1cxmq3ZjMYM38I5IuVSnQolh\\/\\/5II7VF9yg\\/uMy8pexU00ZUJcfM+6UdEWSYbAe8xozkXOfQHOy5bOhKeIHZp+NjDL4mUNhxVIYjAZ67OlwEIJb9wleCNFH0VD\\/umf\\/kmN0+IJLfJi27ZtyqvCHY7YTb4f4WT0BjRKIt9ZDaWBe3NKL5MYFxB3+C996Uv6PCJlbFxvWbQsppHP9bJr2ZBXZ8qqTNGUCXxeRxcilelxTkrbHVJMa089B3OQthmdkkTBKIiByeZmT9OI6HhPc7sKfYW+voxW6lQrz51AyMDg2DtzMoUp5dp1dWYjK5WGKudYPVzgT6cg7HfmaE8V8r8qLMBi0SgU+ZhGcDoEq5cAAOWBpK5erfLMoseWB1AiDwOPAGe5Vo6gwNKfnJiuvmCI5UYZ4YipIvKz0MVRj8fcePfuQd2kL15oCrHxcjWmROLSSw3JyEur\\/kz15tWzD\\/gMdYaL3f\\/rSmV58zvr8WgANEZ6KKqwMrmme+fiplFx+PWee+5RBAu9oQU9s7LJ59HrsGnM96eBEcfJnJAYThoH7z\\/96U8VWmZpvk2yG6zkmbaiyj4hw17SHdgJBp48vofVYOBx83jtdygraS3oCtI5t0rpdzkj42psjt8MRGrYQdKiYou2L0qhIxJvB9V42aiJxqVLTqUhhkw4SSjTCjSClyNMaoxjrAVJXh6n8J\\/Qu7sDwjObh0S5qwiRLGYLL1mafiEvZxVteWsCh2MLogAq2XIyvAiDCcKQAq5MdNRndnacZUQRCL0yNC60QZA81eBrR5OmxF4AYNKvkTia62gDlOF1Ssg9e0by0AWPYkbDJzsxj7e7t1keRe0\\/HeBEN84dsKO+CnKH7M2KcHDPJQcia3RXo4FpRQNl29GcqV40NdSBRPaQbH\\/wgJwPzXgyeo8mjkCZFR6v3ny\\/dD7qRqzA\\/MNtxd3IpDJxUJ46iq\\/suJR+ftRbsSYWzmJzPq9kU8U\\/M2f5ilcvVd3UrT7akRMrJkIvxZ2Wuz\\/\\/Tg\\/G8JMeiDnXtddeq4vbNsYtN4rl\\/6AREkjNwVa+D0NNth34Gg7M8rPZWLcGY8Mt236wjGRswtNr0tAsZYTNDfhc9hLZWqBXZthLr6h5DrCAZbQEytTmcpMRTj4U3NwkgoXH0jYnwcOID\\/E1gZBZjY1io16wFCqES5bMRh+zWkPlGMKUZuQws2ueQ4EF\\/TMUMKhpfsklJ0r9gpDc\\/MUnLHeO5oalwl9+PbxG19Bgzj9R+pozuY\\/bPlfJZf\\/yqX7fuBRyoWz0RqJW+8FncrLJqkfcEJ\\/d2i9HASifO\\/cUuX89tL4Zx4aPcdyF15kbN0vILrepl4KRXuWGG9ZgW9sgJJVbOj\\/iQghzpu\\/qf2U9nU0bTf5nkEfkcuE6zWXSU5JqDU714CaLWdiQbXLuxxCTIz2cGCcqhXc212lUrFjSG9Gj0ah4ctlaYMWTLQh6Sz7GcENcciMuIoKtCUfzzpnZ47FGRZXY97znPcpAZh8jrQQN2qJnKGTC8aNf\\/epX8p3vfEc\\/b2QsqRXKghvHOJiG0yoxMZI65IlwllzcmNAusurpr8dAZrX8ETnbiQ0g3UVcGqw5Km862eyGxVHT3+8KIkmBhkIc8PoQZtLakZDEUIGNg+Anhd06Q2s7Dh1Yx98oCaDgWZkLZYz4Iz0Pxw9JJuu4zON5VhRRLWTl0METmP7wiPsLdWaahDAS5LtFaKqXyO7iMy2YgT1ny+7nyJSdk\\/OurQLbGvI7fMc+aA9UR1vQf7SxmFJX473NPGIlLKT7LKSUgyEI3gZ\\/MWcqmPxTakROAkPX2fPqZQB9\\/DRrZUiy6BUpYQAIK8Rta02aE0U\\/D6FvJmDyK1vNDE\\/R07kiR9oHzuOalHNJaYhCGBNTBkk3rXBepvkEp2pwlsPD\\/rR8mF4vyMXNqQTu+MRhclaLxsWKJYmJLJLeC+alZ2RoSEynF1Vvf9deHsJRm1t6cxPbB7SAak6nM5ckxk8RJPgsTqLrnJ07KMrn0YAZ6vJvje3VMtTdr96N36Po2eVLJXeUhB6+HFTE\\/aZNI\\/Ll7kdlBeomX\\/5wWPk4kog1wThgKPYjxmM891wXPDTQ67WOqg7xHPzoR0PaDiFPZFWNYbuayqQ6b1u2HJVtc8ZkZZ2r+RB19QOLxpOqnFth\\/JyxDK\\/YbZ9FZdjIwTSZFdBMqTjqtPtNqM5r2lwe0GvA72exo6rmI7GXKP86ynNHhdciognKUFx37WVgbG6XX\\/\\/3j7EZNxpYYBORT9ho0+b8ETvLqqdTeGU9neW79OP4fK6OPddLe3u9HB7r\\/etMjr8Q8axXj8CGn+JKG9sbPQ8nDxjC2XCPRkBjsuKQ4uEIoUFZ70UjYkj55S9\\/WVsS1L9jdZRe0TKM2edyUdCQ+JMelWFtQCWXAtrWoGSXPT5+hl1ExIey+PKeG18v8xcSnYKJbZ0+ADqhwbU20kfCXjOYAi\\/6n8dDQ3hek+w+2iSPgt5gQ\\/cKSaKQwUljKsY4KhLZAWLVWfLZ3yGHO+igV4gNCTnXtx5JywaIdo\\/l67BzdgAvKka0+xgLJi\\/ERcr7w6AofHC3Tw7AC\\/eQ+hwDpJwrHGF5HLwWnB5ntSADEqAUsImMDJlSpUuGvycGXs9wYEiVTR1fyjAj4ws56TimEuoxw7Ye3bZ+yPHBWGM7NP\\/LEc0BzGyU6riYwDf3jPY6VSGXdyBGgrjXYL+vQfWTunevOqEsnwbi\\/z1XPCDvvebH8s1Pozc4b0hOmBuSjkaEc2PG68Sr\\/doPjeKNwmii827EF4qKveTd9E2nTn\\/OY2URTRkBfPRp6Eej+ru4vawaJYbpOTL9ZLPe0rVlqvL+zfbhrBdiaMdCCnXqyN5s+iahivghjcdWNG3ewF2UxsPiCLky6SVpbAwDGTIyJKQnHRoamlCB9IqT8PU0JDbtqZFAL0nj4+daHW\\/moGburk3xoMwbmUNyWpp39YgJN\\/YKeCa\\/KYaiF9rgOEdhYHeAV394uGAl1NTT8PP4\\/RC5jiPfcR8aIomdOV9x8pWHjd7dVEmATY\\/K9OAInfJeHzsQawlteR2sZp+9W6\\/F78BAQtV88Jq+vjT6jyN63lBk1js3Q+tomePmiy\\/Ny5mHldrFt3RpBIPM52mriPrkxKnOnGk4YhKJvH42jyORKOuxHAfaz2MZ+q\\/kc1yTPH+8mymavxLZrDUU7+\\/Wy9hKpr2oNuy0Nza\\/OYzKnh0NwBsaWWOwUB7eWERho\\/y\\/MftPF8\\/q5mte8xqdRmcoeN9992lrgcfgVYL18rnwGD760Y9qXskGvBU5tDoM9oTyxuZ2FCj1LDSZGF4QeGunC3xUi+EYdcSl\\/ANPRwjswAaXAroCVAN\\/AozzLx9GrudfqhPnDMsOhWbLD\\/Y2alj01NpWNOjRQK9aLvsAmRplzhLuBhAbMzFjaJBlF\\/7F4aS3mKItERA4pesvkqePACVItAxE5UIBcIZEaiWdgjYAcsgAMHDpPEC84axOWOvgaoHsW7NBubcMUKlZusAU9cT8KY2FBy+XAxqqHp5+8Xwi8aOyb1NKYug9zm5g+IfwnjuTE3Hvk3GkJiEKgRoP3T6g0arl3rty8vh9tZgif6M89LMO2frYPGntwPRCNTY9PDNQZFgRBzV+RAEuYaJFouArhT458+uiY6qYQSCLqFMQD07d6FDo1aCGU50+xNQRwAgL2BFGsfY0mcGc4svt071so7NtAJuLcfe0JLN83C5kbxPcKq7SCPh8Uj0Qr2kNhZ7NKrva\\/I5GyYY5e3\\/0Vh\\/60IdUaYaVRkpx8f7e975XZ\\/HondjLs6xjlhXZG+6yf8gCDEUovXkoj1mxkW4Yy54i58QUwycGwaFLxo4sWAB9YdwrUN+AHo+LtAu6eDwfhnVLtCB03337hEzk9Mw0eobGenwRD5+jP3BcBuqInucIFU8lo3urnc5zqmAA9XxExFRV0Bn8+jwuFrDYqmF+az1y0WUJ4\\/lasWKRFhz5ut5eQ7VIzQH2RV3Q0THKnvtUF4Kn77s\\/\\/K2OiTHv\\/tzXDmrFUpFHnmtkcnVT7MxyIBZTKAp6D0oFZ2mYzI5PymQmI3weIMgLC4pMSyHF0l9zwViNcNIzcMHTIGg8NCqeBG+eYYdb7ev4GPMttgxseOkl5OHiYOuAnox3G26yvG\\/DTt6+9rWvqfEyV+PF98pM2X6igl5dg65zldxtQ916Dtvf4yIaHkBIUSJPi2mc+0rg8EBC4bh0CwGod+p5KHej8shRkW6Erg3yiwcwIEnyWyz01pmQRewyKIhnCn8v+1JfkvkAFl84Lym7skvl+3cfkOefK6kBc7fmxWjyHcAn5iU11Z0aK3nbrsNyGhr0saV+pIllddAp9J78gGjVlk3PoKsf4hn1tWDQHpON8NBXvKpDejH60Apaul5fr6RR7myA9nrn0X4VY0mCCn0MnvKEc2Ck+IxVp\\/nkUJ9PBvcfxER8XIZGgzqa5Js0oVHhA2VURGUIn2sZmJYfKhuG6dt2d8kF58+UWkxybwBv1bwF4MdB\\/zCD3kwgZopeWbyOm8jgGK5NdR2wkNAsIOERGIfTLJ7FzL5VnnIhpayiMSRACqJyFENuXAODBtcRlFvR0ipHpjens5bPBU2OE+ZYJBdiQ5z9NxZAaCwUDWF53+ZtNseiMdDA+Hq+jovd6hjYPp+tPFpaB94sLR09hTU4y7tPQ1qzZo0agtdbemnsbFvB5o3eqXX7mKWUILWgIuLd76q64MTLq5YB4nzWr9kWEMN3++pXz9ARJuYdpuE\\/Hh5z\\/bENUXJ7AeGw2QCox6BkZ35TJTOkWfkp8geP52IDA0NGb4Dn3T\\/uEQooYbLVRERJfX0EueuY6v2RHY2jViMjORxvRj0\\/PR9\\/8vRQjyAFg2P4nXM5fZOon\\/Oc8Xo\\/\\/fQBnTsrHWvPI2AGUP1u1ZQzffv2HcWaWKl5MI+V17qzM1m5ftZj8ztt2dKNz8xhlGwMa8zoK1jN9ONVHLTREr8jzwH35Vz5r+DpeBHo1X4CobE77rgDw4zrKyS0\\/J0VQApfcEqA3on\\/tkBVm7PxcXoaGimN89Of\\/rRsBe2CLZrosKGbD3qb2lys1iD5kx6PXC3s97HRzYFajtMw9\\/OKTE7eMLwiKN7H+DtpKPbAa3KkNISKWR6MPBhARgQf1uqboxRsI9IA3BIo\\/+XKi0Q+\\/KYOAL03SrPhNwJdQyPK3NiVA6Y0\\/+Sz64Q4BrADQMbrNOjU+WRrihJeIa2QFaI5RcjHCnJcjK4EGJoDhEkZ4+A58nv4txuESbSkVz3WjNEayFztH54hA4U2ic5F6yPeLM\\/1DMi+5D6Zh+Z+dR2qjK29EmdRAfe5mCyYNWOeREGX0An4bM0MUq+vkA3r++WPG1ukMw9MW9WoyXeHqtzvUdTk16c\\/y2ZqwwB8REcvgsp0oedoOB2UJzdzyBg6cfh7U2OTnA5iqVH0\\/hQhBMnjcswnqSpon2dOkC1Hn9Qp\\/XygAUY4rKFnKY0AnxhTX26KZLxlY7wBisw4yjxRjYu5dAE4Wslp6vMwxE2H0dG7EcJFWBeNjxAtGgZL7qz+0VOwz3bWWWcpxtIWLZifMQy0oz02xCMzNCW0SMvOVgC9o9cT2d6cLXpYI6zIaolo\\/sL3YjvC9t8mFxssZMwao1d5yBZu+BmEqNl8NO96STsLVlZTNLcEyH4WY+G9+c2n6BT8jBlBGHyNPL93WI+tqooadSO6GGKmhCmpvNk4fvnLTWZmy2ovFMfxhIHj0mcqK7HQwYOjyM9KsnyJ4QixlcnhXpDvzIzJtscOyH2PHpAaMjPj73XNrXL7r\\/rkFLQtPrxitlYTu1NGgpjO+MCBg\\/iOs+QAPONifL0779wuv38EXjWXd6Vvx\\/PdFwfvelYgNxqcHydldB6e3fysVMHIt8zZIxe+CkWV1n43GjEqvFkUtjp7OlWt6WQwQ5ONuUQOzyztGbA+kBXlSzk5HqgUU5hy1CkH4SgWLqS893NysHeaPR2TbOZwPBEM61h0IEcKcyoTYiW0cECUCQ2ApXcLLGbxgNVIFkZYzCC4mTAsokZ4Z0OUzWwathfSxXIyjdEOxtohRSuoQUOiwfBujYshiFcHwOZv1kPaHqB9Dh8nvQKhaSXSeDsuXVfQQL+IXWQTLaYYQkhvobT9lU8AT9nxvPQ8DzWgodmyJA6CU0hT7tySlswlKIFjHSZxb47tlyNo2IEeRL50+yY0WNmhboIHNbmtAKNJa07kLL3FFLM6F771BEA8q2aU5OJFrRhs9WP6YUzPWRs2hy37+mV3Zr48sOeAbgZlkFJmouCKYYE2HpMfbl6OTaZBGgHld9ALWX3CLJm76KjsOQScabRKkp3zMWs3Ks9B0C2LCfNqhJa9wwbxUgqnTB5XNCN1AeWiCbhujRsYtPvgppLg3GNLppwEAF2Jk9IKqyviOv\\/u+Vly1YohWdABySywqzE83o6WC3PAoyPV8hBy0IMIjZcsrdUclhtHIdOO6iybeVM7fxF3yLnsK+sEhJKp+VD99aW10svQx\\/GXps\\/oaDScJqDBXHfddYqvJBMYQ0sri8X8i8bJhc+qlKVhtwZBg2LBgrEydeMYblIuiwbMVgCfwxbBj370IzUWGpzN+ayOOd\\/LhqL8nTQPZHviTJ3qU8Pr0ZhsLmeRMbbaavt51oPyxjaGmSA3iAkFIjrjnIqOh5bvda9bjg1jJ7xsShrqm+XgzpQ8u6UTm7ijyHjDu2n6Sp2dY\\/rYB99zNSqtv3UHueh16HXRNzsGBrK\\/GLEbNGgZTo2Xy1XI4TBWGsrpue4G2oYTDqwCNzQEJNFrwN7ljLENTkDce+8fFCGD4XGUy+FlBg\\/KrDfNwbUtgMm5INv6t8nJZ65ELjgke58GFV8hpfNq+WLpJVcW8+MkVjIRPyZfNoT1AaqoYqojB0KjbdsOStcZoAKBuMdRqEryujAImoEwtxfiJ\\/wdwZZunAx+bF\\/teNxYFdW8VZWFuCE72rvjmpo7FxTx3dPs6WhY5EFh4YQNa95Iz8Dem2loJvTO5Jo9NZby7dgNYU82pKNx8kQyl+ON3tKKiLBBTXwkk\\/Yf\\/vCHKvRg2xFeuWWv6D1\\/59gQ80NiKgl0Zn5Hb8zxIG4C9LA8NnpXGrs1Nl44sk4zT9V5O1z8COKtBCkFuEGHZ0sSnxstcSB1RE5Bj+qCxXulFn\\/Os8flr5PBYXDxc+YL1OzLsNCbelAwqYVeHsj6axOmpH3hyk656weMW11sYrBbkQ9VBcPhkor3j5f7CFUsxAzZq8+EuUUnZGyTkAkdK2pxm5FoDwDKFSm4Bpc2ApUjaLj\\/dmSR3BDfIovifmlBZTWAYs8oFmwTNoHYzGrgTI1ikWLEqs3nck6wlx80aGiX4zCEcA84Zx6cL\\/09EbCtjUlyuFdOP79RGqNboNFgPEMAVSXmsWOlcAVPFfRxm0rpnPFMtwixtz6kMjolkMEGcYwFhOEhIkqcqO4+zAj96CHed6RVWqH+moxu10LOfb+LyrnBy+XHj90rB3B8J7WxigqvW6fDAFIDBE0Yn5eYotEFADKtB3TuMKB5zOma4L4LgPWVGrbKUoDb\\/U9USzAVnj6j4wJmHkfVHnoqi\\/KnQTE8ZN7Gx2gENBr20bjgmP9xMpmPs8LJMI45HPMxazz0WtyJ6eVoxGR9pkAim9+33377nzTmbQ+HXpDvYft0ZBgmAkVDKeSZjPu5UdDY6AUZ9rL\\/xxCXhkzdBSJlrDEHlI0q7044+iswCO7QCGLRYI8hlIaHTHRr1YycH2vX7oPBxTRcWr68WuLIYUcyg6CMKytP41Xg6Uwk9k8PogIcLlSZJRfnzl07kVvDQ6wqS40\\/6KqXRpXdatu6bqFeYtA62qKMT9T7zZkIEoOFNsMekCv19T0KfQB4v6VhWTC7RYtlra0N+JxhgAQMbYKK1PrHmaxtQeycc+bJeW1xPff\\/sXlYDu4+qhR9dlCfQ8RlhRn4dMOguVO9tqn2fjnjZNMn23MUUQ4iqmLRbNychyYlf9Mi83F55JahUEimnhOb\\/mAg6AYlhXH0jpHv8\\/0J2P8VNTqeNHoM6tO9\\/\\/3vV0NhDscyO70Fiydc\\/OoxYAw0NHogehgaIfM+HjBzNxocPRcnCFiYIQCaRYlHHnlEvSYxkyQrsrJczLn4HPKv2Ga6nbOzOZz9XNtW4GcQJsZ\\/0\\/PaMJWjRpxW55QDNxESG3ETURWhDPVSS6oOo2IApZQiESDmLOejR\\/WeKzOSOcJcDaNGz82RL2xbKLf37VHioTxg\\/cMY6uxBvy1Tn9OG+JmYo7t21T5QBJakT3OcXneR+w3aw9Xjk+xEPpbyJPmEso1B\\/bZuPWYlYDUSNpYCmoaSKcfEY1mFXDUBb1kfbwVCvwv526gMj5wgXckmWQfB74yWc8DVwm+YDZoafthw2oTBYkzC2WQor14rkZqjJvHwviMCoJyctWyx5GqQmwIGklEdZbCjgZc0pPA6VhaBYMEvzdFhedu5I3LDCQe1HbB582qcyYOQayyoIg4tjLQ0gUxWgdesZvqhKHR4yJFf3QnmzmyrpgRjsl4efw5zezFjhHm4tMfvbZOzb4S+XGiTlKHYmvMVpt6oIwqHbGSuhRQY4YBBIMRoS6NnaBoEstNndMyN6HVWQG6Fnoj4x4985CNqLLZKON7fKalsFnMHGhsfYwhpvRUXOSFdDPXI2MywkMbBQs0Xv\\/hFJbIl3pJ34jZpIDfccIOGriSlZcjo1Tm38DPbXOeuR+NVPns3\\/7PGyM2DRsxj42CsrYbqiJE991FDUOV3R8Sb6gPAjV6IY3\\/ICNrgfbkJ\\/M\\/v9xh7Qambugn0qBmwOHNB0RPCkcriRYvlztsflELhlfd0RlmGPaaizJwj7nnNaHGFjoB9wyNQp7Fel54lYM3bm8AqFMrjmvEGUZwURqIIHGQ+Uo2texMgta2a0NYJBTyM1WLwlAQuxOMblCWNOXo+XxjnTgmOf57jmF9JsxHFZjCUGQKTeDeqw2GFeA2y9ZGtsGTIhs1gDLrxXL12UYzfsHc4VeSInZSxPT+dovc7roiLqWS\\/3PzxZRkdFym9Fo2OhQ4SD1lSWUuL4G088wswPCQxLWfZCDrmwqdXZDWTfTaGppdccol6NWIj2dvj5DlD0EcffVRzLVY0ybvC2TcaKkmPuPvR4OlZrQKsDWes5rkt3Nhc0s7V2VCUsCeLmLEQNstoyM3MoM3RgEVc\\/96rSvLqhZskesQUHFL4W8d5M2UZSBE39ZDdGQUL8I4cBZFHEwjx\\/ZAI5WzXZSf6wTu5UX6\\/g6gQgAWgtqCUi74juuisImukaFO6mGERhqEXvaQ+jn+ip8MYg8\\/l7ufWYIIyLBaMoDt502g\\/DaDk+U2s7A1IVdwY3R4Ash\\/bDfWCeBvUbbMEVuKZw4aVDIbly1BjHK\\/39xob5IQBy5AhYERdMlbiv3\\/3QELhY2AuUpyYP7QfVBO87jWm4AQlnxB6azdD6+30KohzwuB6sU9uHN5nms3czPA+Cbd\\/l2coi+8YDBW1V5b3GQmTHSMF3FFqCVS5Q7mcCQSkDf2J2mrMU+L6kElwDIZBXYia0lTnEbFmygY4qralJMfIy7Hb1JF4mnOCxdHp1adjmEY2ZoZt9CgWLWLxmFzEDCvpFW2lksbEgVF6BxoCZ+t4Y5+OhRjqIvBOduhrrrlGhUqIWKHx3XTTTUpuRK\\/KUPaXv\\/yl\\/s6czHouS8MwGXHi7cNZTKaFm\\/ExL7MZDY8VzgSOO4Ihr2yhbCa58RFswF93XY1qsUW506JHh+kVNfaPfvQS+cHv9stvHzqg7\\/Xgg2Oy4tSo9rb4+iJgDPv3Dwtl+ajfnS2\\/sp6unHf7Zg5R\\/HPxnaohc8xijqPeLQN41ZYdgxCrB7MykReWIssDVOJu7kpuW44O\\/COjXyiP8LsN33\\/hoiZEJYPugF5Z+VN8E4RXTCtm8WJTKeaMLpfK6KhUcmdFsHjjaN+49pwFcAcwUMwClaXTyJK2EAc3t6lG3vbaxXgs7CJYDNP0VCY1Jo5JGS+naBgSLAUIiMdnxGRCj3faYGCsKHLRWhSJ7XnxpDC8ZLhpk00aJY3ECA8aigUaERNxolKYD1KXjgubz+HvrF6y+sjGOd+HbQn2\\/tiaIDUf78wViUJheOrtxdkL5p1a8GIwrdab\\/RuP355EbhSE1WXJpV8G8Dm\\/QE\\/yuy7fKSuqNkj1GIXlmqTUVSUYg4Mw\\/T65Yu4T8rlLD8jb18yUeWw+owgZ7F8qMXi\\/2jFyTM6VYvUc1VJLOpSaSut9ohoQcYtV7t3wCKvQNe\\/qAazSa+hPLiIHi1huL0Gvj3eF26NBXI1jmefMwBzcdiH2hVog5TSoL6iwo69Omnk55mz4HD+mEaK+bmnEbhJHxREgEUwscJogg3QVX6TQrAo8DWie\\/8NbGuU7bz1NLmMRD7yiwUC\\/NONtWkpUwIEH9vEOQDQgLXPh8UtYA+lAq2yHbkMqahjJfJopR9B8RzEM+WQAlcpwcRaiiyroymODBO18KTiMVgeuF1ibHVRqsmSKhZXGYcGnr07Ia189KLH4OlQ7jXSx7zh0Dco6URLQ087fS\\/C4eaekvf8VKBgvbSdd6uj0G51tTNMgmCsZRqlgBatmCxv8O2Fh9GA0NhoUPRiNhQUM5m58Lo2PnJkMF20fje9z2223KY0fuVU4Ac4+IXt6yr6FBIrjPSzKsIFuvZ1tkttZKHvc3t3J6\\/XshEFFe8GQ2Vd2fBRsgbBZJUPIY6pqDeQ8EI0qDjCmfJBZoTQAQ+1XXQBlmHrzeTU1QZcGJOfiUGV6bq4xkyKc54j5J2fRDPNWWXfveMxDmiKeWTrH3L35ls+LlNFqsWh6wQ3qjW+cK7PRs+X5V9wpYGLEKNq9jlEOn8\\/zYeF\\/lfTRTeSYg1ZSEoWNYaQq77Zz4uM0hzZZi7rQPv7gps\\/JAp5nXoN0Wo4TI1igwifj1XpvaKhVoU\\/fywR5vuzw0k5pe4chLbrfGqUtZhAy9rGPfUwNiBArah7Y3InPYTPchGgfVU\\/3hS98QUNR\\/pt5H5\\/DO4s3xHrSi7INwYomCxactWO5306gW5avyfyQFn5mQ4fJFBF28zCrwShOBFCDZOvqc+dC6te\\/WVJ4OEnRyeYRXaANgzPhPZB3QbqmNpyUZfKv8gnoWx\\/EaFxt9VEJo6Q9E0qkO6Jr0C9bB2gi+pjUYwA7MFHsgXKH+bgo+nXIFwIgK0onsqqCqiEaqbnSeaW5iqpEn+nX5Xw1btxX0B3Z75LfVpwgvlo7\\/jET+K15Tb3iFh\\/hVzARkKiTLnidEUqjcrxduZdyirRwshYPwwHjKjOtiwprCq2GECkd0BXmbv9asCqehQpnqO6AzAKx7RHn9Wjx3KE09n\\/zjjVy\\/xNPQaugjIn4atkPg+gunQgvCm4b5I\\/FBpQcMwaqN+JPeiwaPb680SaGxi4+uQadioSGrIIpD2PFSeUtoXIQo8g2pnjgs2mNs12A4+4PSJ3PHe+fCna1bIo5ymNM9g1cY9W6QPRQkynK\\/A4SUhyZXo4Ub2HCS81gS\\/V2F+CC3rhxY4Vo6JOf\\/GSl4GEb3bzx8bPPPltL+HwPVjIZRtLzscjCx+jl7IQBQ1W2JugBSQFhUTF2GLXCCu32EC1vivXGNrSczP84gSRDqb7B2HXaeSjw3K8IBTthbV9mjdieB3oy7vKrVjWaUaU8GawycueDd6Mo5K5v92Jy8fhzJqdRm+HoDcZqAijvly0tct7tFQINzZ4bLxixhTkXcWImHorjFAW2v8aJIdTdTzxxnm5S\\/Dwd3YuGdJKACBk99QHX0znmozR4Bbq5jE0nyxJh0DcuGiF2oh8g7ytPxibaq0q5NTVmg01QX26hqZTu3l026qXItYqAAa5bBzq9i+fJU9AsOzJ4rLpIzks6czMr6OjQqeV2OT5sYL4XzfWWQVyvBWqy0857aUvzlh+FYQzxl\\/w3h0UZUrHgwiY0\\/05vZMdsbPjnBTRzIJWoFJbyLfSLlU4Wa1iUoWERSE2ECw2eP2mILL5QHYiLi+9v39eGk9bwbFXTq2T6QkzJmgsCIQLsuqzuOCxfv\\/F+cEhiV0YS5G+dJ6PsQRbMok\\/VH1aHw+ojUWN1GROa9ZBfhBFQTRxFg0Z5rLMHTFrYIatMPaJcb4Qpi+jPaTpXNCxjnHlji80PIyurwr3xXlXZkqIX23WWLIvqaq1o5xZuQAuadsNwjMGxCjoP+eb5Fx2UmqqjytXC8DJYg1nH1iE5mrPyVSbnpdEb2QYaMkifxCBmooWdeB7oCzk5zdCK1PUgCrpywVbp7YF4DLTC0yDwPKP+N5JGNDDvTJ9s2vsHPN4A74CoAczVtWizhONRACJq5AkMpzYvPB354tOuYEjQ+CRyneBEjEXMyYjlDS9JsTxuYsRmshcZHGdjR9hfp0S4RcoYxvm9Q3otisHilKuXjif\\/ypOqENckjsKaH27wFFDQ1y+KT6\\/RWaS\\/9SpcyCz5s\\/LHBji9Fr0XDYq5Gg3jM5\\/5TGUQ1b7ezsPxfWiwHGjlTsl8jwZNrBtDPquFwPdlr445HT+T72kNjIUbhqBW684WUmh49vO84aU1Nhsaez1dzI\\/wBkBEYLBVNaYwnFFjyboe3uI5HU9vycT+5h6rF0XB+8H7z57i1q1FZbW66fqV2q+654l98p\\/febaCcrGvtyPKRERwlk+b4e76OfeMGbJqxQJMYzw+kZaM\\/akAPdN4vkoPcMMNl2Oaex0ix0xlgp0CjDoMEB4vuzuenI4Os2iEjvUflf2pymhG+BDDrVwJ+IefTe6yktAWMJ60bFmzzDgRVt7eIfd8\\/nEMtILGNgZ4VsbMOp5++goAHtaCEAoA8fzOKcNKNSL1G9KrUCg3IY89HvjLP0\\/8ZPY3rlubw06rp+NCpsHRM3GWjQBoLiiW++nhCMNi9ZEeiTjI9AtkuLZpbeFkRKUwT2P4yMXK3\\/nlaIAMS21j3YKVaaD2Rg1yVjHJg2JxnbYJnnRn+K0k1mQP5zU8fdx3EAbilyuWrZAeEDo+uHZMN4Azzt6HSWV8\\/1xUF+iAIYGWGo6GOYblsYhF+KsH6+SUC14tOwdT8sNf\\/VIiSGM+cu3Zcs7KJ3HcW+TqxSE5AFXUXdCR23nIFdnIt+OtalzUyYDiFe3ID\\/rbcsM5QTnl5IKsvweeFOj6PLb8sttJ5lfloeSoz8aRpTFwarYSeT8K7hGkhWES5NZIiGIPGCPoLXQZAutS0ng4n0lj8yiL+zCdXRXcjiqiyNtON\\/Wku7eDOQzXYCFefvlqKBENF1XH+0B5WHxoSM9CVbEedHwj\\/Xk5FU5yWwSgdxjcNcj3brwOkxmxGcKxyy2jC2TrgxH0PHfq+WKZmIdRLhhMaSma0x5kxk6WW\\/mKYtKwbQOBXHST1iQ2wX6QYibh1msRVfCrF1HRLOrE4xRbBpONl307MSNO\\/GOgvB+0gaPTy5HCRe1ldWb+Qu4RtgBoGAw1OcnN0JC4Rhqct5xv8ZIWb0mDZXjJhjcb4zRWYjj5kx7O0qzbMR77euud6Nm4o7IoQ5QJ2w08Bi2KuwbnZUD24uYsD4fX061c6dfjZlvk1luPgAp+TOn\\/2F9ixWyc79N4DJvrBQJmqmH9+gG0M25FEemX8sxG41mIWbVcK\\/w+r3\\/9cnxO\\/QQUSQXmJb5xT+YKq9LoeQ7JSKHTDgAt+iKhynP8FZkc018jUob7XNDFD9o8euvWLhRrJs+NuZwkYkLx5uYaePnVuCYrcR6WaHjP26tfHdbvYVWHuBFyU7MqObxdeeV54BC9QtpQSVyzplqRRKQ83LzbPd9TmHVz3P+so9+5c49L8+GeruOU03m96gTH6VhlWWdiDWA6PB0NgagUW1QhwJgVR6JO7KJmE5vlfBqezbNoOLyAhITxd7YBSPLK3xkesndHFArfnyM6BEazokmkCr2dnVawRmSp9myLgTeCm9m455gOvR6nGAwltzOhwPJC0l8GShSVd10alMToLvnYL2pl\\/cYB+fi7MUk3fw\\/6TfOl5zA2lqqcTpN3jDXoceSBLdRCCjkZscvvgHE+o6gVTG0DrHctpgnmJHZJCFXNWZCo0v4ZFu8v+jEIBPZklVRHfyyYs8gSVgjA0FxKYLKhJGdinOWkGUMIe\\/vkndcCb9hXJZv2pQwnZ0ipRlBgQVW1EKuo4\\/z+f\\/bLaQhpzzypRUd6Aih\\/dvedKBvX47phLoxlyDC138iDCbR\\/0TGJHSfcrz0lK5+5CkKRA3vFDxzpp67IClF+b7qiTnzDh1VKnLwugVA9mJcRcmPWrNpHBZ0emQP99gWX5uRvLyIxLRgAxu6Vw705FeoUqpfi\\/EZdox+LuApFOG5e1YiLGshFpYIpZYXVEaMaUhkhRhU0AU28h+A9zzm1Q1rqOSSByma4oFHDVHt1juOrwNEqULCAz852gVUNm5MzNL1GZw2OC43VQ474sIRvcygaHDGSFhtJwyB6hNPh9GpGUaakFUq2EQg+ppdkmGnDUKJObDWUTFOk7qPRcae18DL27LjTsappQ86jR4+qJ6GX4mSBbSVYr2xDY6\\/3s0bIvzFPGBzsQXj8jKyHkSxd3IjwGQs30yfPQ5h7TgdHUdJuX8vvQsjMFhgOmsLQhRfOl2d+ss9N8GIYIDUbTg04STJJE1LvwnGyqhcITkQ1c8asqFg\\/NI8dc6HptHVjQrhKDexrr71Cdn33Fxh6HY9XbE4YQsU1AkKhEXxXcp+cewrByGO6mbBQtW5r2hR5yvY1RXdhjffs6FlZyMoBcFxfnwUPznI955nEQaD+w5zBUC9a3VBtrpdL1ScVDKxM4C8tIz8uGBTCcWmkKYrGoTc3x+nUORUFJ6PaeDy8nPNnc7zJrAOvuNHxAy3qhJ6NOEhOHXgRHdQL58VQ6m14NRZGWFAh9pLzeGyUE9TMdoIdzxknSh03AuuZ6K2Iu\\/TeaJAsrNBDcrzDNsJ54ulNbZ5oKSRYUWXbgsdnwc8WmG1JaPgaHvMnbm1G\\/hNHX6tf5gbbZfT5erwnKnHNzJvSwCJWa26RCWPzgZ61NpBZNcsD8ZKvkvetAoIeu\\/DT+K49w2AauxDPnQtGLYw9lyHl3I\\/Bt4EWeKooqnyZUXgMXESAPIucWAZS34exohCLObk6RTTtgVrqYMKRWZSTSo7Iu05ZK4cw7nLrOmpyV6GaGVJ4WbzUB94VDHjCLEbgHfYPgo0Toh51zL9h7D\\/YUiVr\\/S5ZLubrSlVuiFSq1eQtgpyoFrnkXVASOueCWjmzrV8KbJGN7IQXN3yXhHLlA3XS45sr966vUSzuCbPABLCgLLVNzylErj5j9xtUjFMlSYQz+t0wlKjLbsxv9AaqcsYzpzAvWAxoS3C8EV52uUZ15CdWmT80qR4QREji8kDeFHznyejMX0s1HE9kmNJWARnyRU1VvGw25xp4WAIDemKmyjy\\/f5Y4OCdOQ79etywq07HGWhkIGG6eWowy+THB7iTaMJWBSY0aFOWgqEstcsBrpQTdvihxgNNldFyUjNMZwtFrWUNh4YM9IHouPkYPSEo+LmpSNrApzkVv+SmlwqYbmmBg3kKNxXD+7d\\/+rT6PdxZoaBy8c+e2s3jM\\/4hwYXWTXpVGxmNlMcZKctHzcifm6zghYXNNmyfSCOkhQ\\/E5GINJoTEelO07d8AjB2TZ9TOg5ooLdAy8ivQq\\/\\/AP7bJ97J16Phob+ysIHqqDRhoisudZzhHGxhnK7BybYworeTCOhSJNCN8yiAKMx8gNW\\/HZEjxeldRhWn10CNwukO6lTrjWRhwiOoKKa5w5M6ebTCMXeFVQz0UYVAoqRkRaq0YXp5h1ZUlhUZwNHANpEV8XqjMolkDA9mMdxTf6Imn542Nb5I71ZtpgHt7nLGwC732PyYF4Sfm6EgAGDY0RzWUrlVAFdMoUyWALKKgCelgY1c27vQ10jtiQwhQZQdxfBAJ8796UUvJRbac2bApCde1o8ySLanA+kmWR2AjXM1YNaCI33\\/qAC\\/jAtAnwnVW1TRjnKbGzgX8D0hY1XDOSlemdHOfCZr5kK4d2TIe6c6RMoKFxd+HJIF+lHfnxGpP1mBbVMtmN8zm278bXc36O+R0b4laplT9Jz8DFweIJQ0l6UXo9Ps735r\\/no4lJD0sjpAGzQMOiBBvrxHJar2rDU90AYHAhNM7KzqCcfxnELd4ONEL5sCTSZuogSmR+mYzDEfPTybh5NvtJKZkJT+aU9klw4RflpjclddHHBwkpyatK6n6Eo4CbIi+Kof+GnKWc10LKWI4yzsT4pXTUJkMrY34MZMvPHxuU14PIchgDnL0If5fg9F+zYo78am2nFBRKAjSn383241ll5Vq+JI5F0wQcaVy6+4dl\\/1CnTk7UUTABdj7aYzxdMDQGr5CTuTCyizCGc+byOrmwfp7U4nBGEkTf1JicGHjJEEQjd48ul99sWycbjtZreNuN3DS9Lir\\/\\/HoTgaTR0+JAgA\\/En93JA3LG6nOk9ldPyFghaSYlAgYoUC67hSQ2KpGf+ooThymkogOXf0FkFNPQZ7Z3yXmX0uBAj48Jj462efDoe2UfJs3rY2F58w1vAM8nBpSB\\/\\/QPVOF5ORmY1a+e+BC+T7QjKi1Q5cE+AsKxolRDrKDcWFT8bMbXKT5C2qrNmBeFhpJjxvtO5vZ8RY2Oi9ZCvKziDQsW1Bagt6Ox2XCRRmZJf7wEsfy7dwLcejxb8LBzbd4TTD4WSmzR6LljWzAzX8N8kPnhAw88oAOw7AtaxAun0\\/neNle0QiJeDkybO1b46tGl5uT1LNTqmc9EsHjKqawORCunZeKFY33byyFQluI1w8NJbAAhiCzWmBDWvU779vUq7+XkGTgDTfFVjimTN5k8D\\/PnP98nF85lFROhLxZLEjt2TPNF9uiYl\\/lV9opKO4rViph2Cc8j+3jJZAqbkEVdBXQ4dRTGXQtGnxTQJXVY\\/+979wlywbJZEkjSQ\\/ZIXdCE4KNjhu0tBbLMnbuHpat8BO9Vqkwf+FGA6U8OKqXCSSfNqEQO9GicKmDvdtWqeXJke8rkdFOUronA3ZdyRsiMS4ren5LW3Ky5BtlT5Tnr7DTXf8YcDO4izC+AHKqpCY3tuKjH5nezWFTlzSwTR1vUSX9WZ0kawCXKafmQ663r4dVTg9Ps6RgqsnjBYgmrlqRWoCfy5lpW1dSGfta7WcXUyaiQyeGll4aBxkAv9olPfKIi6GALKRYHSk9GtmhSr9PzWVksYjeZCzKc5GNMutlDtA1uVkktx6bdKPies5DLveY0kTe8C8DeOTsJrJBaoiEyCEUResWR4JSQyxVhhSWdMnZB4KgSsqYyPGhaHXPLoBSElt2CKDXFh5QZLFkdl9sfWyqbRp6VUnxIPQ51s0lbEEFHjgYR5aQYhs98RNpjap11sqdxob\\/62xp519VzkT8F5MjhXtm7bjdQIyrqpjyMagZsfMNBLoRhzjuakYZWVFWbfXIUV3vIpWC5Gch8dgFu+2VQhkBJTQx3Fbzp+lt3yKP5HXI5KqSvey34Rcs5bZPUwNj3QPLnX\\/47DYpBPxZuuxwc7MXrBsVu+Iy6v\\/AbvDeQ1KuXGhkzrYoGs\\/Ltf39AeveNSU3CcMrkSy4NjMv9YowQHKVlMz6cFm8Mz5plrqKwpevJXVeYT5e9A46s3eKX01DlHkH\\/8NDmQ7Ji5WmyvfAM5JhnyA9+NiTzP7NInu3aI739y\\/S6zB9ApTN7EJw1SyWI4lBtIKWb5Tr\\/cunqw\\/oYGJV5s9EOidZpKtQ6s1k5MFN5IJCQkOagwlR0Gl+WAb0so6MnY47F\\/Mh6LIv+sAzNXu\\/l1bCzRmKVYyazMVuj5d+8Rsvdiu0H5nPMbWw10tv7s30o7siW9YuhJQs4NETmahwhYshLanZ6AG\\/bw6tow22Si3L27Da8tleamTwPE5eIEIZIefc7mu8+aerZMZ6cNBFV880urHUA8qXicLfvT2uYXFlsJVOEKXtOQ1HGxVkcTyr00CMJmRnaKPPeVoW8NSrDY0YLQAlWC67oouuA0sB98vstXDIDCz2vHJYkZ12z5hT033y6cbbOvE4BCaPDB2X5AjTfZ9IL7QVFHyq0wF6ODJqCI\\/dI5sRNTaARXFeWvgHjpqlcnCUm1Z1U37bX0GP4lkVMwQ3wrwyKEmYEzFNlnWI7LeAC5kNUZyF\\/y56yzKnpQ\\/jHqjVAySjbMqs5PNil568LY1h0vE89tUs9HMHRBEkfOecZefdrWvWacSns7NqpUVRjCx1yVnqOZFGDQLh9XlHaZzRIC1hwtb2Un2ZPR6PiAqZX4dg\\/59qsYdmWgV28Xu9lK4ResLRXwdX+bTJlOkMA\\/mThhkUYth0M\\/Mfo4dFTsYBDGBkLNRZWxh2KlTUaLDGbzA35OuZ2bD\\/QO2uPDZ9nNw9r5KP47K89kJOGs2fK8lnLpAHE\\/fPrOcCawG6MLlhsvbJbKaQKFyyWM9jFoItpLALZP4JsOxZslRGEQd9\\/dIGEZjRJNypg9zzwmOzqbdF5uQi4+Gk0RIyQElKinRqSBQG3iIUoXzyiwOgiqqWsewzCA9wLvsfLLvehSDJXWqtH5WiyB32yokErkzOO0xTRsqCQp9QGCf8IIJopmY9F9i147osuGpO2vn169U9e\\/u+SAaoLsgAow8dke6JKqqsWyQx4yMAQqoBOJ2bpcO1gfCDuk3esaZDzAfn6+W8G5LmurPSTs0jn6Zq1Cx8AUVNd21Jo4h2C905LC+71eM4PPpWTx0D6dj\\/e51tgIBzunuNe+V7VO7J9tXTAg9so23yuXKlcVAbokVOx2JRB7ghFCVm\\/Iy1jYFjypcC\\/nGyU3X3VqK4mpduX1s3qtrsz2GzOlC2JdTLMt\\/LNk+3YX\\/Y+cVAWX3SWzINm\\/L33bZSvApl36qkBef+pMMoYaecbpHUJCmrZgNRzLUIGlilCYwnzg7lpnBxnAYIIA4ZpHKvxKrBaI7O0CZNxjd4pbQvn8oKQJ4\\/ieLUI+J70UiRDYl7Jxxnq0tj4XO5QNFS2AywYm16Rz2XllBLMfA3zHBIhsd1B9rLJPRnNJ3GCG1CCv+WWTbIKyPkmfI3TsThPWtiAk52Sk0+Xl6Cez8LAY2r4Q0Np+eFtG7X0vp+zdT7jyQwCRZT8RnvCanRunOYJt4t2jgzfsSrKzaGsm8euXbtxrDPMQrS6ecBfBijqAj4UlraZl2iFNsJqZ1DmV89U79fmXn1V3\\/GZ\\/KaIXlq4usFVG3LhcH5T9Yu5ajgmrRjGLN25svno43QyhkZd51\\/y2t9jiygSwUgU86Ehg4ih9AOiP3nTpSfI1tEdcs8dU\\/N0BIOHQtQUzOuGTa+2BZwv0PfSEaij3UMTUCWbnisDyTOic44ZTu5njegB9lDl3\\/nQ607F+TQV14MH+6T6fFPb6R8YlvbmBjiXYajERnTMyO\\/\\/K2gZcHiRoSWpF2xl0qJDvEbjpW6wCH\\/vVMFLNST\\/3HOofcAbPdYtt9yiXouGxvCHXs2Gp6SD8Moj26l2hpp8LpnGOJfHfNGO\\/lSa3ehh9avLikHRNKDA3nt3QgQF03Cc9Lq5fLpccdlC2MFhkPJkpKWtEQh4GETRFIA2bH9WVp+2ShrzjymjGFm4j6bAch1pUByfD3N6YbWTDtUYkKjLXjpoKBaK5AjBHh50MZ2CCewittgEjCHUCNB4zcXy68duk+fHYmAHQSzk7xc\\/e1AgCCoTLlJTL8MIN3+4NSkfbA7LbJyTIHpQyVyntCGnGSJTtY96eqPgNUnLrBHTG6uXPlRHi5JDlwXMgeD7RCgvYBFLtmGYFC2VduRxI\\/tkoH+XtBPU3U1eE0ycQOGHG0MrXleHyYtWeF9f1mggUKMhBacws4EV3OflKhzuJukEupSZGl4LiaNyCR6EkRKqpOxXKmLG01coS9Er\\/6M66AW1eBTIioZfxQh7VOskQhx5cInETHETtiewb+9YV5D\\/84Y4xsXScv+u\\/ZXxwz8+lZI5y\\/1yGOcvgRywc6BGPnPfqFxxzoXYRDrke\\/c8DHKnOdJQaJL7b3sYfWkUhuaFpL4uNX1GRy9BQlcanCX5sWGlzetsGMrFzIXOHZ9\\/Y6iYPA4CYnwfGj69Hkd+aFicu2NbgZ\\/Dn2yKs19Hg2Q4zNDUztRx97dzfZZJzOobmKKP70VnvH7zm6chL\\/W0ThJwrGQ5vCB6qzLUy\\/ODUjSKEm9682Pykbf4NRS69MIl8tNHQD9uxsyPDfT3AlsqTy2rkCwQ0UmPkTAJ\\/2XJvpU23CQxeIAEDwrvwY9ja6ca5dYcFmk86kqVYaHruUBxQAWDQsZjaa6sBE04x2ynYaSn9+iAbH\\/iAM4hDp2ewp3WrsHYUrAH4ow8qJABb5IDhtdl7iygc\\/BYasxRJ1jfYAyG7GQnnhiSE+fPlEcPHK5swvnCeCTkU77nqd1KFvQcMLbrc6kYGeXcdNNsWfep52U0a2Qde0G\\/8aMf\\/VEGRswrM2DifeaZXuna\\/QsZGzHp+Jw+UfbrN1zN6rFohXRaPR2LAJyNsyGgbY5PztEsIxeNzP6bvzPkS6WmxjVPb2L1DVjYsZRpDLtoOAwlicHkc9jA53AsNwniQNnHY3uBx2DzTG84RyMtanuBS7jKNTaMI6GmlgG0HmTN0HXDzvkU6N7SBqB3937271g0ajNZOupquafa5eo13Vouf+0Vw\\/LkxoxsxSS0gwIF+1CmHjcywb5nu0zPh8O9RjHGFCMlVMpV6BJ6sWf96P4+2dLPTMdgEm0FMUgdVMz6hXEPYhocUZFsQqVjYagLxoWJEChz+Onxff1auW8NNQLfebL0ABnSOxqT\\/war8RAEFyKdqFLuPiRdWKiZNPxyejE+gh50n\\/E2WaB64LHBc4T8BgwAqOKSUY9xz67DF8jlJ\\/RI3+AuCbbA8HFNRnfXG3npmQmpRU\\/zK58syRe\\/X5Lfb4AEFa4l81bC4VIZM1Yx5hQnadtN+ocjE3noK1pxNFgCA+pxJrCpJkjHgXZVsFP665H3tV0o94Bd7gCa3oKK5VDZbIDULkHNRxqzfXoWh6Bke7AUc9lnEKKPAFuKP0XZ3sSm1teD9hcY1cLTZXS0ci5s7hoM1by5mvVyk0NDejuClml8Njyc6rwTDc6y7triCz3b17\\/+da1asoFu+4nenzQ0NtPJzUK+Fi8LsVWLjbyIl6ONMsUio1ZlZ82JYUglSSZXENiT9+zZi34hOS8dnVBYuLBftmwv\\/EU8Jz6XpcsLaKexbN1qZGMiCO1yjjHfgCIywspTSREOf5BA9KJuNg1LG7CRDMCzo3pMaGLQyh0EZc\\/uffDcAyi7i\\/y+1ni92sHxyZoAJ8m97K1hl8UBTfqAEcBSg7N7B6F9D4f6ZdkKbAEAU\\/f19UtjuFU3xFJppAKY\\/8AHLpJAy3PS1rEMlPRDcudduyocKTJlrlgbJTDyyilCZsGCJrBwr8U1TxkMGkfeRzPqCdNFN7iwU8A84SzIgYDKyRptuuXLKSY6inSEs5Wx6eVIsSM11uAmo0ps1dFWJHlw5Lbk1MD1118\\/AZXycm\\/WgBgSWmo9vi+HYFkgYc+OoSOPi8UehppcfLbYwmSfITK\\/hxU44fMr8s3uplGSkQplit1h\\/WXisEC2oyQJwE3Cq\\/ntECj6ezpJHjAX8Yt3osy\\/Kyb92a2yl3ZSMJwPQeR\\/hmIh404FmFuf9I6j6\\/Gh9Ij5EjH2Zdtd0PfNBtwKn78HeVBAVI4tT24TAwAoqKYxtgm8XStIXRq6BrQA2N1WLwNVJ8j6I6fJHff+Rp7Zcghsz4BKcVgBb7cUlxTQUIm3mzYG2wGEhBWgh85QlXp8ZFUu6JGHJFHXYDBf3PRwsFH0\\/P6weRB5MEiabl4i7zivFz4HIXxhu+Z3o3jvBNZ6LrYTnnKHfO0aTC34dqDaWpSbVwJG9nOo1B5iP9T9rhUF17KypVlROIMGKVbyPsdxl7LPfP9kwN30iy3Ai9bLGJr\\/g8ODcg7ED5rPSciGZzMyf0ZGFp4hOir1+70xufU+YHUD80zlCD1YP\\/B+ZUwSoDMrlJ0fGskjX10tff17kMeC3S208mWpjr8so\\/P2xrzhmcUwWl7LgKvZzWluThyQRZnx\\/sudQ3qheT5vT9BWORk6MoTk5AM9LrlTeGPFlcdkWaTZTqC3psFaJSALmg77pDIrN3meynHzBe7+QZf6jpK+9muF\\/VgSQcf077DQt+\\/YruTnGb9MHAc4lrxuUm7pt\\/08WnjJJHk08OAkZAtBv+RZwd5i9PqgNSB1prr8xDNPyvd+\\/CQoy81msgBVxcsWt8rsuaAux3xOLXpR1TBO7TX29MGr7pCd3dVGTTc\\/CCMsyZGjITk05B8flXfGWb1yYtR\\/7rxzhyzG+1+PYd1w3OS+ZZcHtH+MmFpcv568Hh8cIgAOdQBAnCif\\/9oTsnXL1LXltKBaRESUHFGEEAde7r+\\/V97+rnZ5841tMmNWHfp6\\/eo8tmYIxdtrohXNa9N6\\/ri31WACfuHiqNYJ1q7dqHl8ObhVVqzulznTOdrj1YibTGtnczn+zumC17\\/+9Xqxic20HuX4DRk6lXaFLbAwV2PoyXEh0rJzmp0njMZPBSCGlrwRJ0r9AhqfzQ+tB\\/U7LWpcRf+AwQFW0O\\/khmHFjR4WeZ4\\/oT0m00sjUBkhlB9IjtyYu+OG1LOFyticMDlQBU7KIi5sLuTu0eyrcYynZCKFXMiwZIULZscmeoNXvsjKqHDUJ2BCPVp4mNUT0FLAe0ZcCoNkiJzjCKk0xwmCiSsjB\\/HcBQ0taPH0y\\/+5Y6E8vnGLzMCf\\/9dVgLidSjLaOqlrKKAKu1dCCcMlMwb8aBVUUGMdfpY0ZaCWEUBAVXlKhE9mq+WptcPy09052QAwdipteGKSOvSDjQh51O79efnfXy\\/Kby5dLh+9vlZObO+TOEQlWzBl3s7NbBS0+jyP6VEYaV4JY6+o75OHEeLukAmUL+4F8LmxLR8vaaRQ6du5Hq9kB3o5iQ7lHSfcp+cv4mvVKvNlZydkdk273H9Pn9TPOUk27ThZ7nr8IekN7tB2zZLEUUwYoEKPOUS0NmUG8K2LlhTk4sswgYCQexAM7vWUfWZlNts7vfN01nCswdkenTUAGiP7Y6Te43Po4QjH8tKeT5WT0NIu2BDT6+3ErVaxgMIeHUeNSFrLn8SIkqKd7QWGogw9WZFlA51IFVY6daTkRWATZRhcMASqASBBcumibvbsTKiWN2IRnzsXV3A9W4GwM4vN\\/Mu\\/rL6HY8eWX6iwMME7un8IBCsbEWNPfDU1uHNOPUluuMon559eIzGMFY2O7pYskjLiDhscA+HjwaYwkhNJEoLlq6gwcVi2iuNFaDdceeVimXdDXjZ2ZmTzs2h+r+uT7YeyWn201zcHSrD77gP2FV7m7wCGPrsV7NnDqLjWmp5YxEUsxeKmqlrChodlgwOd2mZMFjeqLkWqtHWH72cKd40oMfPYHnmkS3YM34YQGTJcON4qhNOr1tTKldE2WdIelxNXdgCb3o3QvaDESglQ0reiH7Li\\/KwhUs6dKG0o0E2b0U3ut7EfZhEf1ggZMnzzm9+ssIKRioGg5D+hupsCBaD1dN780PvefA6LIgwvqX\\/AAg6p\\/cinyTvp\\/WiA7NnRc5PenfA2cmt+9atfxqJAQQIjM\\/mc4ccLBomAQXwPTGRAd1PDLxkRg1POK6e\\/8XBRx1zcEKDrBe0jtepsV9Fn5nZ8eIwcIwF352ZPrhSgVkDSzfEMWDiqxYrxSCLFOMnvfjihEazWK3eR64pZVAkgx4XBlXFA3YmIfPZ7jeA8KcgBhGx\\/\\/waRt1+Dwkq5D6NpAJdno+CJBM6TkUu4hHwvrRtIbV7FRmW42vQJI9mEHi+rLDzFgWi\\/DCa7pAP9htfOrZZrZ4FqD\\/nZ+mfSIAcuyx8GIRxJEABOVAAzdXfsLMteKJ195p1z5Oy5CFMTWykhDoY+0NfD2Q9n4Mehee5DXHrZGR1y2y+65UiKug84xcjnCujOF3E9ghi5L6b5hZt4RfC9e000WGxzFwBAAVECxc3mWzvilw6c70Xoqb317U2y9NzTZfe+PYpG4eVaveyIvO0qECcBrtcRBTZUqeMH0EMEfAbES9V5rZ2g7zdTkQvB2CAuOYamo49JfeTUFyy4vSIcKVzkVtebzWXCwbwLnyV3KvVQc5w3eg8CjlXNxe3bvdI3i0rhpsBj5YZAciRSQ5A7hDc29zmVQEIjClzyd34Xhp9sOSxduhgGl3NnCOvwXggL0Q6IhF\\/6+AMSmLgJ0CpJChsMynTcyp5cd8uOLbIJBZMb37wIONRLtG3jJdi1GFdTSJIKj8uf8vo7EzY0w71i8nZbVDvzzDlggWuSNacuVhY1lZzKmHOAfRmb2TZEGVuxBjBSUz1ejbX0H0891acoo5tvfqPyZkaDJn2lwenmBIPzRWx+6x9H7NCjh2JuFJbR8DtCqnwYXAcYad\\/73kUqtcbq5Xe\\/u0\\/SuKyvvnoximw36jrlclZIJQ4mfbwooo+np+OCZOhIsUbyTRL9zxNGb0GDomfhNDlvXOAM78Qd259qf+5YbzxxNj\\/jImMYynCTXozTBiRAIpKFi4YtEHprlvWJUuFoUDyWRol5HhJw41HGAGnwBQwtXVrpvoOeWS9XI4v7njsIlgy5cH7W8ZHDhQFeVM7GvMlRsvQCxG6CkDKkr67VP6RAq5DXj+lw393q7Lr9OFbptIDitglKxvs4bj8R4t1uJQHeDhtcOc+8J0CAiiw+FRMV8WelowmY1G7IfrFKGUtqb69GfS7KQhlTJfQXbVGmaL6h3xbyy5U9ROnV8X0VBI4v5mS6NbedgxbYr\\/8ugWJIXn70IMRU4DT2FmvhWWplLUa3134vKpc\\/1id\\/\\/+aVcnb7HrxjF94KbRqgTFhweRpYuUcTv5R2yFMc3nmigqkbgR8dKoNlpZZqRFxMg9rn9INB2g\\/kTRBVYwcNdgLKAwR1Qw+wDjqBF5KZ+9R58uD2NrnlUw\\/Koc6cnu8vIdS9+MI90tq8R+FtGVRUM7i+wf6USkbk3ctbtD\\/9pood8I9LhokTmz6j4wIlyNn2yriIaVAcHCVPCkv0NC4+9o\\/\\/+I+KjeRzp8vgvMBsL5tzVLUHMrrb8c5czoKceWcT3VL9OQ6FLg8ahi+W7QtuHknkhMuIfCwVNKdgqIcDlAB2qTv80\\/DdORVd1jZOQD3z6GgW1cRnJXcxprxhgKeDGg8s8DqUWcSXK\\/kpzhg0DXDOQfpCk6B5E7rS2NAiLp+o4UNxRXuMBLI7Zb5yJWgvVp8r4Z\\/tkG\\/fl8RmElZsKAfsNm7qlX\\/Z\\/YD83w8hl1pRh0hkVJVtT4EySRB9hTCKRJ27DmMrwUaN\\/zi6FWiaI09tf0IaMXIzAjrp8qjodwz7IT2GjY1HdtpptXLKmna5HDnZDORinft3gqVuu\\/xu83YVgXnttRfLmaedLpd2PCYNdc9oO0SDghg9JNKBLJ2DT0Sc\\/788nR38s3hLhmw0NDakGSYYgfsqrQ6yYshFbHXCvYOqr+TN2wu0cC8aHMMpHgOPnQUT+zxyrdBjk4bCkE0FNL+76567EYoAMoaiSZZIE8Y2qoebnngKyclPpLJj1HeCwOmFsO1nwj3qHTJEO8OXRDUPQT5XHtRSf550AcQmsqkAG6nF1ooBARkLH9VinU7rKFeILRC5u2sh4oaxEQ+piMuUbCTetAzvA1okkfcpxvO5Z5tlwax6WXFVXA4V75dakiXVmQZ4kM9B\\/zHimBEdP2n8tGNRUF26yX3gMnhD6FVyfrOplZFD+tDPcPCiIM7pIAiU6sCYVj9yn3z97VF53bKsfOH7yJTgMLpJegsOzgG4+jO\\/NSZvv6pJbrz0bGkHLrQZfYWzWwtyKmSjz4UmxPfz63Vo+J3vFx2xOQxakiWLUYyD\\/a7HCOf+oZySzQJ8JLPA83nOCkxQtGXlj3uWy1fv2CG3PdGt5\\/UctEU+ck1AXrv8YRz8w0gTcI6S4FENNqIvCeWEvgHNZdMRYoScCaNaEwg4i1aTfB5S5\\/bpLaTYXIW0B1Tg8YKU6RFIJPTxj39cF7jFN1oyoOPNTfhifTzbd9MekxtuTh6oJdMYeUxYWKEHpBbe4nmLFdnyqisu1+b5r+++C98FQGqCcXl1\\/C+F\\/YMYRgzSgUWPNgJn7xzftHh5Fi5ZjaSzC7g55kAWirN3bAU1exUGVEOAYxW0mMHWVBE4xCLODSWhbPXZ7veWF9O7T\\/J9SfDDc6jTIn6fW9QiByrklsF6VswaJMgYZmmWLm2UL395pfxqfUr+7+3PyUjKqfBz3nHHfnnqzv1yyUnICVEQXIMJjrbWKNBFLYiUWnWzDMUOw9sBxH7iQkmjqhrEIN+S5ZBlDtbp+orFMH4D1x1KHUbumJdbME27ddBMbVxw2SnywStmyFnNcI1Dj6vhRODNhlD3z\\/uNJEDZVaiNxcIukPr\\/s5zOoja8SjgMHelR+DjbA29605sqMC3rabx0CX9uguC4LTq3OW8\\/x1vl9E450AhZBOBjbClw4oDUE88Az0nGsre\\/5\\/r\\/x957wFtalufe926z63RmaMMUYOhNQIqNIoj4ebCgSWwBMQlo8mmOJ4nRxBqj0QT1JOF8sUQNEPRoIBJEFFFAadJ7LwPTmD6zy+y+3nP9n3dda5552cOMELb5zm9eXO49a6\\/1lud57udu133dMX\\/RtLj0iu\\/KMhoufaq8t+5YGQ1oqW1MmqHMJI3FEYLtd3dvjJ8vKWW0pgppcY0JJNKeUhHjrXXzTSu+RMW3lSxZTRmyub7hbtWJtV5pnbqvFpmPlTJXY1s2g0QnCXvyHmWpUk0aV+zJayUsX\\/7fA\\/GLO\\/aOvabvEvvL1jxYGex5e22K7lnL9IwbZEL3xeLBOlU8wQUiiGILo8\\/CSHM9RTRDhEhcWpqJhD3auVM9raarImFcD7RRebdB+YetCnbMVmsptdOJBc3XxcdOVku0vUbii98ciQekzB9bB6taZzyjvNrXbhuN79+1Jmar3u6Egzpjnz2a4pQ3r4rdtLFPaTpezVb6Y81G0S2IrKRt7QMJkD0HMDPlSy0nxZ0r9ovzf\\/FUouoY2jge82QUfPN08ducAX39XdGvlN1TM6elNduj0RltHkwV492YltBraHpnCnXSJdqHjXUASFutdInGW8tAUWthwRFetGnj5Amdc3KuCuflaCYBFXrFkQOrVnSz0C2AL\\/WRC5kJjnJadaNn0H4U4tL1FYA0QSJ+hy2KaOebz3xDHWZWZ4QrYguZ\\/vMc55xzZqoE+PGjj5c+UHs0Kqdbm\\/Cdxl\\/S50czdSlJ1TtUNr1HSw8NDaTdnL3v7rufjHvjybjmeiFS5OMde5z8PL0WLGqO6dNKdNrzGSRoulo9ughsbBzqEzUM6aiVtPdEK1gTCB3ABMiYuPaq1SMa46livz40\\/v7CB2Ld7fLnxMcyWkdsj1BFodcvb98QykPHMq3rvfdaq03tIQELSFY3xX5z5sb8GSWHXyIy0n0QY7j4FzfFFQ8Mp03uuKMOiA\\/81u\\/Em\\/b4XmzufTBB2Hr0XMs0l8z5WKqSaBV1\\/FjicCkSoqo5EQ7FS+z6vOD4dQ4FcxEri5lIJSmCPByd18k5OW4kS15\\/10CDVJLn\\/reFx99xZQHfs4C5xIj3c18up1Svcnhi9iJgmMmkOoCs\\/fF\\/\\/7P42r9cEl\\/68ieVQrgjaZB22VNpv8Cf7UjEXtJq4wkX2cka0GTPkq\\/xjv+2b+zZMhhfuxyBq1cpFCX1N0GLGoy0BCp0P79\\/9GjM1Ta78uHReKZvNK6ZWmq1GZvU6VW2EbG28dQpCztRHWKLvuTjtRSOnY7We7bW63PGRhu+yMDQetE4rE\\/aahTfT7V8IwpkjMgP29S6PiW6W1WuvkoL++Yfq55C07bbXrVYoMDpMSJ\\/Oni\\/XWPvBYoo1lShMPqISIpS8DC5rj3U\\/A2zkbYnO7PokKbtHoj+prWJx6SrrGlNmrtJPtkmcn+6tT1xSdeoX33HTfHV96ib62+pQ++NY\\/H1H0nr9VOqNEuvWixvKTXL3XdoR7hhRNFR+Yjw4MnnnaWBXHjQcfKXN8Wq4pG0oT\\/8K+oKWuIYUQ6epWDRucfKl2v5VOodX4D1ZFjkp88bmSNjoSn6lGccUgSYKHIamnGlF4hwK59Xk\\/UxdbPKlkR2k3r\\/tZYUfGwyY\\/WKK4XfhBJaN3kcKfbd0BQIgpswEkyBSiFvGJkLgn26PLmeQ8jc1y7vIReVcp4c+jWR2ZgLqwXcGE0+a8HOK9y55kUXXZTyOMDC0Hgf+9gn41AtvLe89eRkJt9\\/vxrTj6UWEmUoHnwmFAv1HJSIpuMUOSS7qE3rEfseEJdf+r2tuFOMB+9MzVJoFFfixvCJX7HX\\/rH4zQtj5Yr1sXn1w3HTD59MPiFI+ZaE7BQ2lEDKWMmBkvK3O2AsdHV2iQG6zrzFuOCP1lmcqZxJb9XrB5rLPH88oxK3Tcp23HnrvbG71vsrBAh+3Wva4sBFzamanA\\/NoNhT\\/lKHeCpSkExh2QFpUZLYRVe9FZjZpvWYU9rKWrRBCdWUkbp1PlR+Zt7CecLI7ptgWP946QqxaEPQ2VkS+LLDjYzUWaMLpRxGZb6q8HZsU9xy7y0J40kb5WaBm6eK\\/PbEw4+N0990X7ztWEnZY0ueC9LJrCACaLC9UTCb+GnqcQqCW9wfz9UyCiUE5ErjjfLGYqystm9ubW64WJMmdFzQF2VhX3755ckXsmOd9y7A3ytJVoef07CxGtF0WD\\/nW7GWc0uuvGDWGswaz8xeFrRGF55K6+bc7OT7FMC+613vSjR\\/RDE7OveX4\\/938ZlPfzmBh9vbOuu8mIoutnYrQKJyjxE2yYGYLUjUma+PeP1x02JXnf\\/hh6+IC+5aXI95PZaifLV6tUhttG6+CFCLQH7uijWp6vvQ+TfE35z76rjxlOVxu9ARf\\/ujjYJXKTfVm9wzCToIl5ZkKhJ5a4q2esfS9rpcD5f06MWWYFs\\/\\/eHkQ7ZNga9Ge373aFnOkPj4RWvfCqMZzFZNZV1fUqntCrhQI9QcT+vrt\\/xsY1x4w2i88RUz4ndPPzoOmSf26N7HYvosEulrFJUVQqNWpiPbO0qGZizacfUMT8AEOUpoxTahXkR9JmzpDL2aY+PQipi717RYtkJUG21L4hPv3Df20XL6yj9vVOHrRt1NZ6oCR7uPtJTBWlihe9t7G4BMUXrGkdoYXqWc3CuPXyVGg\\/\\/QuMyMtY89FbXu1rIao1bmQ4G4ktSc0iL8p+oeW1Ztlg0iEsL20u4dF4\\/puubeGOwoN4rlG4V0aS8p+NiQertkKjdP13dldY3MiPVK7HWPz4wZkyl0LG40F4JA8AFkSq6ZEADn5kyBYEIiCF953xUCOdoh9\\/f4LIKB4HIOyIdsapp\\/JWcTy1Ex+b3kVO0WeGq7CKDkzSL5N5UQOOL77X9qgoeJBqYCNaM\\/uXyjrlKQpjSVm8zgYHlNqqh\\/\\/vPBEtahe+PvoyRvW8pc1mYiY2lrVcnNHrNi3wMXqwj3VykczgbQKxp0BVPj08eeFD+7t4jvfu9XcetD5SYUWT+9ora9lEmpXf\\/Hh\\/889lwwPx556r64\\/qZr4r7b7y+zDn1ZUz2ruubS36wJXF3Leg7w6Ff\\/dGM89Itr4g2viHjLSdqARDM+TbZmZ5fEXyVEILMSo3NL3QQjYa65g9h1bKAsxWltKsmrhmXrUVq1cuUyMauVWRD4dl7zmmNi6i7N8S\\/fuy9uewoqh7JDbSoqb8syI6om+n9evXucftBe8fr9Do\\/Z\\/SvFCvbDxObV1jqYcnzmH52gUCP9bRpUb4MKPalX\\/DicMHrcth4BtVvG0rjNnFpOU2uyEjpileZm9bP9QY3r6ODS6FDOcI\\/DxidX09lUREtBAIsJllcf2DezVrJZl8CigmRZ4\\/jvJqTNTUxo0gnfgxwhnA+rtBd\\/3qqIa\\/ocNlf5m\\/vS5QLoBiIImO\\/V5uq8efNS6oDr1uQ0Xa8K44cebotvfv2KpEF4NYspuTStB8pCVkX1ugRh+MW1m+PtJzTHbvLWd9WE7dP9QMJi1up7yPI5ZWea2DyD9i9x7PCy+MR7FsWIHKUP\\/VJ1dFroF183N848lyplPnJtvOEElZuMzYoH\\/m65Ft5Qvc1UU8JytqRV2NxA10dzPVBU86bYHu8QpO1zf\\/NRaR0t+JZzYt2q9XH+Vy6Iz3\\/h8\\/W8Yl3YWra0gBprGyj9140DdZ8RVhjl+nTiFXJqbr25iM\\/cNBgHzJ8axx+yd5x49II4eI+2mCUiou7RZdr9V6cymk0D\\/QlsPGVc0UyBQ4cV9tsgU66\\/Xa2spU0GwIxKkc1C7tV+tX0QEqlHYtERm8VfORoXqW3Fd\\/6VwNyMlGZpG9kQh4gS43VHyIw\\/aop6J4imflwImNFblYfUrasCHtOjqae\\/zFPWn2dE0Wa2djhn0nprIi0yEus3SNN1i0d7j5EENxuvN8rcu1f9Afvnxj3z94uHxS9z7z3PxBLRs9+7WiCQ5eV+1SWp3yxd\\/Be1ufH+l0+i0LGoETzQ+dSv5QDkvLrbpK72wdjN88Q1f\\/Pv1nIIKJ1WASPTlef8889PAQ4+h9Yzt2ZOwe7rUqSKFgO8HPXaOqBoFui8K6u1n++dSnOCKdzTkNIDLzv8ZfHUM8fFFT+4QkQ8JfJnbKS0z6DYJoPQmnyh0eRuEaWbMTSShPEP\\/1B5pL1PiLtuWhNX\\/cd9sZywHAxElCIITUETQ1AWK6UGptS58dkIQIigZHbB+a\\/7tWXJkIULDd8UsT1Np5Nw\\/nKM21Lsf\\/bcWepc+\\/EUWb78yu+a6rneP6HZTl5ZoBD1XugUz0qKUpuo8bINFaP1+ON9sfKxvvjFjx6NE1R8+qaT2uIVB81OHCwDqXGM+Vz608bc0U2no5IjtOxoW1oKonuRliKqXdIsytuWFpwiLOx+8eD94DTL+sXTTuuKd525OOYrXDq3rU8b2qOpogPWZcZ7Sw62XgHeFFvxkjY1bd2Lr7unvU6\\/WIfjtZeP37u+L9YsH4jPfPuJeFpxsPV1KpT+1tLn7UxEuHiXW\\/orTprQOT8HAsW5uDzxbPONanGAxR\\/84AcbfcZd6e3gCd\\/l32hOTDqaQkIqy\\/HhD384dWW1MFahZBY2BhAuEmr3EEwoA0hf4KsZ0NtcIfpJdOM4zJo1zsti\\/O53v5tAz+2ahf6+8bjkm5fGprWJfCqVrIxHR10D9KYF2woXs7bJ17xOfdH3UP6nezBOfi3J3elyxO+MYxavjfP+pCmu0wR+76ejce2TT5WptHmKhIr5eGHblfEj1dguE1nqeiVuZcHI\\/NYCXNYRV1+0Kf79J32qMmeBzK2DsJamQtCm1MhueIuWChPwlCS7w4paTBdrmOhY5LfQEXJTcrrwL2ermUF3rSl1LB3LelDWUg1e95aqBy2uBgtX\\/XNo+8525boU9uOvz6jE6RLl1\\/5Nr8X7PBuvfs3LFHzZLV49foeacqjSYLYERLWBPeqaw2Kbym30U087JfmlQ51lJHtUNBejqjVUjlsUhyOxR9P98cXf1kb2qo0qBVJ92wFTYo9Z\\/bGh74kUoG1rmSkqBVFPKLIxJvN9YKxXpv1oqn5HqEf6OxXlbYk5gyUzQzNOnSaxJo2Nj1gosdiLBSCJm9LVHetG9o9fPtQR37ymI2697dbUY3BomC5\\/c8rh5cQK9\\/apTrJZuFb2qN6pD\\/5mUgYEGx6qk\\/I7FYAgIHDUqhGU4Kf9ojL7vzUHJrwmCAyAZPqWU4MHZhPKdopQ8+imd7SJAjvAuqiTc0st30tOkpQ3LuHfuQ\\/JecmtAWtr0aLgHi74hy\\/VBd55tua6HaaFM4ceBT1az+uFjC81XbF2XNR0U9O5BtZtFItwe7r+8cfvEbsesHss+9KT8djSZcKjjiff8d1nqEpb+\\/v8V8wrNx7RdvPdrq5ZIs5Vz4A+zJmu2FCMNaBI7Ozbq45q0jhjlk9hBVIClFr91BL\\/Akiha669QQuYpiEjW29eiIKwjGMCTvN70nJRa2gItNNmqRjgZy0N67SEjj0uzqKnltwVYoGIvzwx4tV6zZqvhicb1yZ\\/T70wU76sjW\\/ITK6N11L5VEILtTeXRbJpM5dw9giqpw1tF5FntosEtybBWks3pZ4yirh5oAS0Q1VR0q2XHZfGlVphX26LrTVdVP49ICaiduHg6AH48JP98f2r7xCloTgvteng1yJwaEtl8mSijqXe7GnnwRVpKfegSeVI4aDaGvMP1uXcN\\/ODwUf50Y9+NEGpgFF58ZtW3Wbn4YcfntIMlNWAYgHpjzn51a9+tfFQ+efzoIh9MefZoE+nTs4+noMmebDF\\/iI\\/fT\\/5Nai5Q9imC9y3mxqqae2nTj3JY+pSX+3NG4Tx6IxPfKjse\\/3+S1ZHb603rrlKftnKtjj8xGMV+dS5Fap\\/+XzRH8wUT+b4csGtnomDpy2Ng48cilsEDlk7Nj8+fGEt\\/u2B1th\\/96mJpeyVBy6Ic1+rYFEL2bd1cc55LbHf8SK8\\/fsNScNsFHd+\\/\\/i8OttDf4KdAPTNa1nHmst\\/Txec6TBVgiAMtQLfurOUWfFYLlYrsX+86JvJCsmjuLTSGlBnjLGmlnq1+ngSvKIeLWxqbq6L11hCv1hJDm2Nf4s1ojP4M3HDHHXPgfGBT8qHnro+XiM\\/dHhtJLxim663rrusrWwfLrGqw+kiSkt0jjdyLEWUhbWj45tic1uphKf1lm3P1s5ZlzT93N56eU\\/bUON8Xe5y0Ew9YGeysGqr+2NGa0cqSm2VAPfuNifu6+2JL39\\/z7j2Zzc1Qr7dEnRA1quV4Uv1GS2rSoEbrSOZYqxRSjQ6NGfyhA6zjcVN4xA3YGQRs3D4Nx1U4SdBsxEAMRyLV97BksAF+bEDDzww5cYwLYFeIbDO4Tlfx99yrkHMV\\/guTznllNRCGe3A\\/YAu2dKRc+sdLhfUKrU7E8O\\/6QiU6v02Fakwt6+3Hjmr9wiAY\\/Kdb32ngNH3xKWX3pB8FurF0Be33z0Udz51U6IuUP1jHKXOx\\/vI2jvhKPXhfp1C2WIL1u3VcYxFqq+7664l8fAd5T0su3e5FlHIn9EOLjtwmhpxHHfcEXH6Y3fGt3+4KbF8pTB6bL8IGMsBCgr3mMhBDBxvfOMbEyAd9BBjx\\/hjiufoHWtA17o5DZOnfZ6HyCweeOKhwFA55w92j\\/X3rYyyvE6daFFF3S8tIolIMZbJwEAZ+e2uWztjwoa2q1fyY4+tiS98e03c+IQ64ZIyGC4rMmSAq3B2oLHhOwhnWGHVSps0ocPkY4HbRzvrrLNSD4FLL700mZJoHG6KwtWf\\/OQnjT7hRpEwcVQkXHDBBUng3J4YrUn00MLg80ed9s8LgiDL61\\/\\/+vjsZz+bzgXVOosn0SxsozVt\\/p4HLM\\/xmXyWhpL8vOC7F8eFv7qqYU129c2KRZqQj7x5Rbz5jB\\/HFb9siwu+T\\/i43O16p61MTnxL355KFqMP2uJXT0+JKzufiL9\\/Qp7gDYLMjUptPr0+pmrH7RNyA+KbwXbquKSABmbFw1JeH71iLC5bMT3efWLZ4qp1tmjiFxwp9qxrVVDbX2+Y0Fpya7KB1Lau6ivqhXCMm01nuwL5psOB78qYAvgmAPXlL385jdExxxyT5gbwN\\/92kxVHpHek7e\\/6OpvJjwTqnzu\\/Kc4+WJA0tdtqB7Eiivdx33CtrJpoxgSWz9VSf3+sbrm11AvaWvyH1pJRvN31fkVbo7dB+tk0WhajblpYtsre9bEERlBriJi6qwiJly8Ud8u8OP+SVXH7I2Uxc7tSDKl3u7472NG\\/FSucwfJ5Sqr5RfKqvyChA9BsgaC2Dh\\/s7LPPTpR2f\\/VXf5UmBy3x3ve+t0Fxnkc1MQchCII6wbvJxRdfnATHwpBDu6zZCHaceuqpSTjZmTFxMUM\\/9alPPScBbv\\/S165qNUc8vXu5CoJoKdqS8xbs+NO22E8gQ047bY8koPffvzL6UQiEz0ZHGm20x2sluT9hiEGMUiZIyZ4h3Ss4IkIVcKjUUj+rugYlFz0wJZmrvSJx\\/eWNvfHMTSXQuNaxJDrm1BEtKYJYpOrz2sjwxPV79d\\/Je+Ej8zwWOo+JNx42FwJPCDeWxOc\\/\\/\\/kGphbTE5OfjZTcpf3oX3eHpx\\/et761It7+acDDzVtADDH0kpd2MU9EOJvqjV6WqQPPJd9ZEv\\/7uiWpNLirvYwP0Heiu0TlaU43TxgvqKajJl3oMCdZtJh27I5ECyFu3UcdIrzAERAEEmHybmt6dYSE+jU\\/AIEPnHtjJavNIjk\\/gRn8tksuuSQtjH\\/6p39K+UES5pzD5mHexKQK0nZuzxSBLvtxZJRJuvbaa1N1+YO33CD8oDoC9e2Sohaz29bL\\/1wfHfPKdr9ff3BOrO0gj\\/B0uaU3l5wiu6iCuSnqBd76ZVrGoE6Sd3oyvUTAqtewIA\\/DEFaO4IE8m743hl8FIFd5pHaqA7SDD6wwzTO85DKXRgfrYX5CEp2NCu\\/Um7upziomM4rcKUxo1T6AeU6T5zaPqXs9eF5InzDHRJPZEBk3NiY3z3y+YwhW5VTVqhio8lvX3laL3zpJboga\\/Q3oGcapuhazWVOtuV6RPVimKuq7xnhLOYhNtY56hTzFwEqX16P0nfWe5E2AImFIq3sTo3p+6BP7N5WF1X00cpw5Revk6LjsmuXxz9c9ra2tW1m2thLE0z6SzlOM7lZuWKn+EaW3Rci8EeXm5YupB31BQkeUDs2DtsIv42ByecjEJiyhnDt3bgP47ElE4JhI\\/EEmHS4MzE+Ex+iQqvmXqlQkwJh9CBqCAdUC2g5fw1rKC4K\\/G55myFie4nD0s5pPtB+DqUolfIvvo34vRC\\/f+tb99NlHU4eYtfCqM7tjKalV8mDWlWk3xan6vDpZxcvF249vtX79vFi9XJO2sj\\/uUQIIvsxeiGfrLAxb1avVtcpwirhmrBCYr\\/TJG4wJe3bnPGMsEpvbjR4BGeibsfA4eIwscG66wt95D\\/6Yd77zncmlsG++A4nc9EAJ8VM0parsLcikLTWhL9UxQ2uwNl5iJu+5Z0Rr56Z48Mn68MbIFohLWykE46PjDfhcqigZKRrBNuOM87Hdnk\\/7ny50LG44UNxz3O9ZC7LAAQ4jgMZMMumkDwiU8Dt\\/Q3gwXdIg1XknU6TJ4FOdh2sQBaVRCAPAZ6B\\/MGzLMC6bE1UIWB7Wzc0C\\/+70gW13\\/Jd0zi5RzgGXRxPp77upYvmIhYviUQVLbrn2mfjUmbunz\\/VsXpHyQpu6S8weyKC99xFRq1DBTQLt7j27VznxteKf3FiadAnpUounl26K65TZuGkEraSJLfYox09MxMPKWdXaD5BG6AeuUaKEMcdATvR7h2d9FJXC2a3zqJj4+NdjqSFIa2OjsZC5gt4Brsg4TV32xHfw94hUY27iu3tze\\/5IynjCfRbFdN3uuKgw1DthsLfMmbVklNnNm5Mv59reou6jJR8v8PGa675b2c1ocEqpDTsYkvE68zMx1aYt98\\/bm2pLlKdsis9dqN54VyFo03DeFFUeSsGwZF5QHDdunmhpM\\/g6B7fOAbN+7dM69zw+Pj755iX2\\/vve976Guk2MyHUThRdRMADQ3JwpEs4555xGwpuD3B4CZ9\\/QMDIT2PLAXAdBxRTlvARToH9AQ3oArP7zVIRNSbQtGhJtjH\\/D9\\/ADH1Vj7LzTUK2hzbYk30kq10uu03Hkka1pod155zOxXObSwn1LqOvB+w4lf2hs7py0WOetWRU9U9tiY42iVZXsrFhXotJnk\\/wXh+LMDml7jVUcEYfdr\\/u+\\/qG45Q7RvxfYQSNJ4JIWlMA1NbeV2o9NpD0aaJEd6WLKcyEgOXIn34AsiDadDBbwJlll8SYybbN0h9myEt26gkiqg5oypQxY8VZSEi8xUQzlnb\\/8ZSFW78hJc5LAgSBqluTXgBTVe7PHYNkzsENJcDoI2SLyswINJI5AHvfFdp16QUJHLs2LnQkxHbknhxA+tOY+iIYRnjZZEROO9rKQVVnCEBhaHRPJzKOP+FrU6+W9C3IhtQlJNI6KAV6YoAZfI6TLJTHs\\/iTeqztWHrjZa7w7lX5sUi4MUO4bFfbvmPlofHfZvPjVw8vi0M0PxX875eT43DdWxfJnlXPa7ak45pW7xZdP79P8DaRGj5yub5d5cf3trfGFP1drXiHaF+w3P\\/oGno13HndvnHXG4vjBYVOUVtkYf\\/P9x+PZekungbT3bqiDmsdKYRtsrhPgllTfrfWpG3MvbrJKSi43E4kTTydjCvGSy6TydIGDA9W6yJKUNhoABgdemC\\/oN9i4cuHNTfS8FCsByKVuuuTkjsSadN89U3gJirdJnYM6qJAvF3PRWtsSfU39CMr7qhWjycxrbik31NTJoV3daFv7k9DOYywU0RzRfQ4WI6kWjvXXWidH2ihOmGdkaTymAtkRHnFOc+p8Oahl1iEMHzlIoG6jm\\/WMSvm0d2xM8zU4PrO0GcYHtopefuxjH0t+LZH773znO43OUJOaHM+jhLmw4GvRVjgvPkXDsTu4upxkuD\\/jioXcXj799NNTRDSvl0OLUO\\/G+2hIes15kjFNCeIgXLCREXBBE3rhINBwWZp\\/E4Hbbr2g\\/ivNkOHkz7Eeud68eYsEF1umMpLSh129en3C5K2V\\/33llc9Gs\\/JSf\\/rnIi7dK1LXz2uuWxb3qI9cf1Gi8O++t+z8esmT8MreFu942wxtSi1xVte+akj\\/iOgIdhD7Wk8SkLxuhVhWYF98mOSuNJV+8F133ZUEhfRMzhtTzWHGdrhm2NyA8n3uc59Li8\\/zmiqwISXKwAb+dwJj14USFBpuapkaqhMFtzZtV0naSygtl1riIIX3t62tTlPTvKW20rlPd1RCCB98cJ2CUbM1JMNlQ\\/Hmsk5ndBzkZFvZ8yFZOzWX7SXhrtXGGzliI6ZgE3DwkJerbCZV6DzQuQAy0e5b58+QRiA1YBOOcDyBFGso18\\/ZlwC6hP+AOreZ48nl4aH5Q3sx+VwTolA4OMk5kb9LxYn6LD3raIOFGYvWRQNjnu6oPb6yzrK1q5LUB7WNxkHjtEBW6+TxW2Kqfj\\/zuAGxUg3Gt4UbXrqGCNkRiVruUtWavWb9AXHmwt01FtfGR75Nn\\/B6B5pOrZZ2oA0dcU\\/f7nHh1XPi7cc8EIsXzIr3nrREeST1F\\/jCrHoHnP6Us6qliF5zSipvLXSlzwMOk127aLbpqf5zGpcO1cNRPgOeFD+bjenXIfn1ZuqfzA2dl8C0kkZw3s4bpYl9G5UmQ2VTSr7dNQ3tQkQQbk2Az6p5bCsaWM5GVyT8eBNVj9UDHCrVqamvV0tPl\\/48PdaNTo+ZXTPVB+GXJeWfmKtrEuCm5rKBC5oO4Xl087S46g5VvNO6DNQOoeWUnlGeUS1bgYvBGTprfJZEUumjWiKVib628sLtLaUVxUaPImH83IeD532hAveihK7aS5x\\/42gzKXlNHb6fBZSFj3DkHCX2E+zoAxtDa+U7TZ5f4mEJYX\\/7299OP\\/GnTPuH8AKOJo1xvxDqLIocW5lfZ3vC11RHkfcrbzZ33xYFE4pYv2JzAIqRIk3BBc4BPVzXgExXzGPN9uxpZbUCkUPllmOaIt7r4OxXpfhQa1mTkLZwPfuqmkxTIdpnzIYkZ7SM6v0aLcQQRejxbOW1tJaJazTe0aISROPjKxNt5lm8UKo+27aYAdwnIrc2sEIQOiNdnGrI81kp7ZOZnwjB7Nkld0pRq+0QBUniG21K1TrpXFz\\/ptuWxgPPLpXW3S8W1bVdrba1k+tzl5t6WQFSAke989UaH2cIYOyekqikBracQJtTswSV4B3pLWIDeQ2px8faflLNyxzVwWQD6fIiZ4JoAkn0EaGhNAf6ckptqvQNfB8nFfA0\\/p\\/xlfYnbLZwbgSMz\\/BysOCyyy5LVeuuFLBZ6oVl7ee83I6U2RctG1MPa6hMTjrz8FgWu8bmzt742J9NT+dYfveqeOiWR+Pjb3pN\\/PX5v5BmfCxUKxq\\/d7SKPOffraYVY3GuoI2n7dcRl1w3FJdfNZrafWqjlWGjZ6ktU0ef5vjMfbPjyLYjY+6c3eJ\\/ff2imCWM5EYV4hG0G29E9Gp1zbYl+T0eY40FzSICnDs+VrIz93T3JAsAKJj9Wfddz8dlR9wHB2X4PnOFJcJCvPLKK1N+NUGsZGazyD22SbgUYhxCVdNwkUBmHKf3HpVptyrl1GoN1rN6npE8nTaQ5jqWlEom2MeQqR4xEo0pX3f1jcPx43vEIH3IEXHc4keTAkscJ3VBakqFADIb9dqzc2W8880R\\/3LJcDypFkk1YT4HE6nN+jJboMEdGgWLKXxt99R49zknJwD69P1\\/Kz3n+999ekqT5KkB1qs369YXQY\\/f+mLYtqLSnZWiz4T0rqP3qWMD5XDQQQelyvIc1eAQPxMEqv8rX\\/lKWiTeRUzhkGs7tIf9CXZwEuXAlUiQV+n1uA+\\/525CuXbd7k4r8wxqBaHU0qL6yleuEpOVIE3HqL2vYkQdchFmaqL\\/6Nxj4i2n7yIinb444aSj4+RZtwjfR6CnLQ49alEs6VupgIYYtqbXUj9IcrzebEfkS9xwwzpp5Z\\/GLsLxrliJMA3HjvT1cXSNEr3mli07PAS3mNlYABT9opGJ3rJZMSZO8m5v0fjveUUHi+7ggw9O5ydl9PGPfzyB2U2\\/6Bxe2lSbyop0BIFpwI+ete9YIrFtbtkRDh7GvQQUMGfTZ+0ml2NTFPeULoq4XktStnoZIGOaCIOayuoF7v\\/UU7virvvnx5O3PSF0z8gWUGhZliDeYJmQqro477w\\/jY9+8s0JTbWp88CAN6qt\\/ty5VZCnXBxEfCGQsNYXo+G8CyIEBDYwYywUTAIDTV8DFq3BsgYu8zmEDT8BRz8H5eZgZw5MRWBZ9LfDdOOzRCIJ\\/eeRtxwpkVPuWWPap9kh3s3RpsQ8dde9XfG7f\\/FQskymqbD0jJHfiw998j1x6x1XK4\\/3eMw6+PFYOCaOy9Zz4vH1AzGusp72sSVxaPta4TLXxxP\\/oXSAgpu9S7vrmOmBaO8so5Htyh2tlT\\/SK6qsZwaUw5JpOtI7VE\\/c1pmcm8bq7YDHtlo0TW0tjbdqqZdx+aduPdv0esEuSX4CWIwpgSsED6wrghg7SD5l88nRac8JwHAi0szfzTffnNIx+NBstGlT66g30Bybqi6oTfGDq56OxWcfGHNmPZu0l7eVptHd65vck25WXL6filNl9rWMqMpDAjJTudIFuygoMhA\\/uHJNfOiYstgXgidIompo8MQ\\/qgaT+vesvn6VVXXFa099NH50n7C1Q5Had1KG2JwKUWel3uT4hA+NroiR7nkpezB9GI4dabT6emSjwS1i7BA+1hUBwR21Fv7TAyl5M0Z2u7wrqx1OJsnpAEKsQMMQRjQfIX1Ds3weF7Xyb0xRJpbciKOdLKQ8tG8hd1V4zjDmPJQhYg7e7AiiAr+oVWREqWBSz3H2e8+M837v9+PoA0+LlU9tiD\\/5yO\\/F\\/od0xy+Ku5WTFEvcE19LPgIL6lXqPHruSSENP0f408Pi7vt747Ef7RcPPfZoPLtpIPGpdBoZMd7amAm6OxEEqe1ArGdsqE76yrPxO\\/6qVAgU8HfffXc0i4qA5i5YBIwP6RbGiI0O6ng2rx0hn3IahvlwHs8Hvg6vo48+Oo0Rm26+ETZyhsV43Hxv6RO1zt3C\\/\\/n8pi0pnpEEPCDo3av7SJuq\\/ntWEC+CkewHjRrOWlHvnLsFcTPU2685OESMa\\/fHxqUT9BvETOjpSGALI3qa6kn2PAftsSrzjG3Pqe+c1ECKJ8Hq1o63yWX9njUj5giClguu22e5upudhdIgfDQ0HLvMtnJpOWemAzK5QNket7AZIW8z0\\/krB4Nybduu8x66eK9YvP9hErBPxGHHHqqJHqMRa3zk838YDy55LFS7GvcrWHLqsZ3x7kWDsV4wzD21cR+t9M1C7cJTN69RrG5NHC+k3L+d93Q8vmFGXHK1uD9+puCKHJthqIlrzaV9SHunZiJxQ2XCtkhN16J7rExXDAzCsFnESHvZ37sF0koCbULQdyplMCC7dWx8NO32a9etSFoHDQTFHwEB0gdG85BnJaWSw+X8+0SJ8Woer0r4ZA0AEIFNMiXYxZZW1n2WCIP1Sp88NIXWytIewn7PqrOS1dTNiAp2\\/LCiaYv\\/NNikaKWquztUmgOnSrPoLjaomSQ9y1U2Ho8JhDl\\/2h7Rsll5O9H\\/jSsgAgXDxg5ZWxr75t5ugRT20Pgtjb0FGF+5fL1yerSp7kk5TrVUSZzYLJE3nHy0LOHulPEcbX0yepqFJordG7DBfM3nEeBJpWtwiYgngUVt\\/sucxTmn3yPwgcBZ0BxJNASL36m9o5EkrapyJuiqcOQBnNy3NKQrx276e3nEkoWVn5\\/7ZBd2wIDw8Affd1bKCbb2zBYl3HDSTjACX\\/HDq1J1OqbNRkUyP\\/apt8bL9pmtJpBrYob8OmUFRTkncOb6JSlUDrsXw8T1SVafccax0de5LL7\\/k6UaN8LYU9KO29QpyFQ9iJA2ZDqHJILL8tophI1DyCrRZI\\/jO0XZTyABl9vKDqqQ8hFPYT7wgRl\\/WlBjUnJ9npkxBqDOv3ONZqDDr+tiGPQAfSF+JMJuJE\\/nlM7UoBHZxbVI7INjW4iDiowt20HGfJ0lma+VG0MdgJSq4WfPnp4061SlCpqLMphTKKHOWBFRbtIXU254jx6BNTbFvUrNrtu0JQfbLUkeVHfW173uhPjw\\/\\/vhBPmbIu3aKYEbFLi1q+W\\/GMOzF7yBsUg\\/zq3\\/xvv23fg7i540AJNN3gNH3CBjFscDDzyQqsWJfuZMY8\\/nf1WbFFrbbStIkhchupWv6\\/NymkDMX6KsuykfuE5on6mAkWe2x5133RHf+uf\\/Ff\\/y1W+KirtEDu0hwXv6rsviXce\\/KtY8c6sKy0cSKZe4eeJZabw++Bo7psWePbOibd0qxT+XxJ6zn4i5h2pxiAmv0Ge+c1dJcFQMSzLVyWbmSInzG9CioAPsACxVqjvpUSfU01\\/VHJtW1+Leh0YVTVUFufoQD4xJwKcMJ\\/bZptp42q07hDEcqI8tCw9\\/5GUve1kia\\/qFcFFsfmZKQ+BszlcLXWMHWpG5QxPjiWAjdDAA3PvQqiRdg+MbdY3B4LE2iMl2Ts8u4sDcULbM0rG+S5tyodZkTfDAiJ5huHz+KcqbYTXTN25DK\\/V5zfHEhpJFe7Y+O611pToONTfq6Db2zqm7M08l3k06vGIsqLlqvFa9Gh4\\/dTy+c3kt9XIY0wa2abQ3Fgqkf+HF30l0vlMVTiX2M6a+gF1T4iU9ml8o5yWOMxrOAQts+bKvW9GIZlqbMDnkz4B2EQAxgJRFQfgZs8QCx8CZMNbdVKu5wYk2AJuPfjlt4d\\/H7RPUUwc5M5mvC00D90kCniLLqfIlnhUF+J8pEf8a3eO3JHAzZ3al3ZevcZpDDtldZvMNggeVTFTssvycJv4Nuj2vXt2beEFtio0MjgbVNr\\/\\/+9NVvX2M2Ln+QPyXcyNvKdriqGH92Y3MB4v60Y\\/+aRx76N6qLO8sIS6oB5ye+jO1Qf0+PNKoEkDY8OEAl1M7h7mJaYmQIXhOJZjId0cFzk03GT\\/PNc+H6coYHkfpVl1reh+89db1z7FOcoBF9f1abUv1Bc+yZs2Wz23YUGfp6q\\/XwVHBT2OQnub0PeYH629srJz7P\\/qjVwtVMjPxzQxrl2vXRkHklfsn35k8kWLr3jD\\/pTQd+Rm0FqiRE088MWkxdlD7ZJsbJKVb6tYw2cBkgotk0jmIbGLmOMSPENg\\/dN1bDkbOTUwnbfP3qpov\\/5vNTk963jaLciMWJcBqm1dTm5fHL1V29Hd\\/e2Fc\\/bPrY9cZu6auPnvvt1sCAfSKhZhzfebCJ2LVcu2Uj7TGV2+TabpLLU591QnRfGtPwisOdq+KzqmCsL3yuGjRAmnrWxoLpq6Mw\\/ZaGi9vu1UlJLfG698Z8akLFFbX35+MxWX8rk2Oj8zUOVqwi1Ub99tnKhDV+TM14rgxjjx4jc5dtoFaM1R2m0HDNbcL7SFSnYX7qoPs2OZGagbLAige5jI8ovR+5z3GweU7xs\\/+OpUmtlTQpN7YsHB4\\/fiKb8fZZ\\/1eXPOzO6NfY9U\\/sk4YVfUKEBHRDNm\\/0+qLu21kdspHjneUZUj9Qq106NUuP7VNFAqt6onejZk5KG26aoMszYWqceyKR9cdo7m7N47Y89nk93b3qKuctOrS\\/mmlFbShL2mUXQWlXP0M7GP3xLH798V31HN2j933jD\\/5m4\\/E3mpv3QZSVkSjPe1zkn\\/dNP5i1NFLKHTAqgh2MFkktHPEiAXOYGQmApMSTUYCnMWOpgPGRT2ee9dZY9pk5WfO3pWbjjmh0EQok1z7+fuG8NjEZLGRc\\/rEJz6RInrWRBwEHb7+P\\/9M9WMlE9lRhx+lxPU347AjD9M1+lJw5xvf+FoKTAxtGo7dlV9cqkrtvk3CP0q73XfrlYkcJxEpt5Qcj3fde2nKw83QvrCHduH3vDHibW8scYnHvLIjPtS6MM7764fVmaZbZSkDjcZyi3adF+847RXxrretjTUbHtQOv1YJai16pSYWHPCWuH\\/J2rjh7mfjV3c\\/KI2T6l3S2J\\/13neluaCbDbQW+NRoXOoFCfeDHwQm5lIqm4vVYElspzo7t0Cco2Mup02dlipE1q3\\/mzTvP7joS3H7fYU0\\/6ZYtFDlX5s2ZJqueE7PgZyAyvWSpm4ZEvHuBRdcHYsVVPzKX8hv1pJTy70EKXOsoUvS06TGnbQhx\\/pYu7Y3RSaBGVykusAjT315vWZxOKaKMl3l\\/JE6TRb\\/RTWdI4jD9bZDTj7nwmahIOFN8SnEp0wGggEomZybadMtUNZ2jqA5+pmzOVswcrBtlc6d8zgXhdnBpIOM4Tzswtzr6173ukT3x\\/tGqiBs5AMpS9qwQamGzrlx4muPSAGHUZFy3HDbr+LuO5fFF770b0FQtQYXtwqwNq1akUayc7p6HKxvKnvMSa0lJofNs1LtyNoNnUkzrReL11L155674vBYf3V3dG18KA46fGYsOmhufP4vN8eX\\/v3ueORBUg89cfhi+ZfvuzEO2uuyKNSHW1VBMaT1sbes0dN2U\\/ee0QvjLbLixnadFp\\/VhvK9W2Tm6z4ffeh2pVkWJ6Y1\\/CsKhYkEs+m8+c1vTjw2jhADZPbcWeAwFxmnHc3jIdzMuwEPCSqlax2nTepn131XwtwUS556Mu667fY4+7PL4vyP7R2HLLgjZkpLTx0vK7XH+6YlPsphOWGj4lDpHCpbeje1jqQGl4Obpyeg1ljrQMqG3zFKXwNR5hWnx6E9ipJ0PlqywQrGsnlgSJhKaPTkHkDeq\\/Hqaj00Hv3ZM7Fw193iJDG2DdaV2di4WLRFwzfe\\/IxSRLRi2nOHSqcmXejcPMRMy45Auho5T3JjtgFItj+FX2eB4+8ImUOvOa9lkfkzDnJUm5Pk+SJygOzmmIhcjyQwARJQ9vgZOPvVGjr7j0RLgZIhbNTbcQ9HH\\/PqZE7edudP0+epUGhWxvbRh9enKB2LEo09b59umctdKlxdmO5rZKgMKowMPphyi8+KZGj23L2iR\\/V23Md\\/\\/ODiWPLo3XHtzdfH3Qrygf+\\/\\/qan4vBXKtVw4iESin3jm2tU5rO6SGVI06a1pqZtTfW2OomRmOY9ZaJPW3ikdsPvf\\/+bYvWU22PFAytj+tTdk+9MXePixYvjPe95T4LhYRYTIQbIwL2zMaG1eRZrE8ZkRwTOG5xdijzHujU5p8LsQveATHrfWWfHhieXKVB1R\\/zPz0aj10BT03M5KhN4ubUpNbskZ5fWhEGZrIkOLCZiBVfFwjftLgKj8jsdU8vrj6yHyEpNSjuGEm06RdPXXLMp3vL292dV9qLyb2tPELskcLzXXMdotv4XjF7m2mUiWjImD+2GkLEDMjn4gj\\/\\/+c8bZqC1FQNahR0ZwZJrN1PxoXnAAGImEYTBp3T5Sn4gaARFLGgWZNPIsaiB\\/oAi9z2x26MJVg0\\/GT+5+VvxyP1rYr9F+4hh+ODYe\\/7C+MgfK38DTXmqZNY993eWC2GKi0w31z34M+JcAaPHxcU3lijdys4DHzjnyCQAH\\/roJ0JdgePJ8V1pbxqX\\/WQw9n9sLE45cn2ceHxXPLRhmvy2JXHRg\\/vEyYfsGXt0lMn\\/Qp1L1g0PxFPjc1Joe\\/7Icmlkje\\/oM\\/GG05vi\\/3tkF3FAdqbngHeGtME\\/\\/MM\\/NHxvzkH0Esge\\/rXBzAiOUzjVCGbOGZpHOHOf2W5BI+\\/HAlZQp228xJgc9aoFcfmN3xZk7ry44u57Yt0nN8bXP3di7NV+XaDsZqhjDmiRmkltBXptEs\\/KRvVc2DytiCUti2N1071lDwZJWE3cJs9qyr5245RYtn5RHHWQiIoF2Vug+rtOmeedU0ckaEX0TZXmmzonvvHD0ZCxEP\\/9rz+chKqrKPMTRRus3W3av3ZttI1uaY7\\/mk0ht3ew6wMYNasXE4LzDjsVIGXTqOdNR4qsK81I6pQ5NWkrfA8Q85QIYSqC5WzsqFn42ugTvu\\/cYXVBcE2o5SBMArS7wWGwKDuHItR8l4hfqiP7+3fE7J4ZiQClFRJWt7wdqefM6JLRVNc6CB55N95vak275tDIkMagud6\\/W33UOqbGeX9wXnzt4ovigTse26IVdM8gdXqXjKag3+rmcmy+8Y0n4vLiiThFC+rtb98vDj\\/04FioYtDBQqYpG83A0wAbqSyO6+UjR18RA3UYHhYFOUV8OsxKglmMJ3PA2GL2UwWCwOWtyXJkkWkbHISqJs+t5fKNMW2g42Vv9nFx6bUo6TVUDMX83eanItA3nHxqLHngOj3bdfHR90Xq65DQzaPcd3PiU\\/F1uRS3gsXCXjbshF69in5ITGy33ntrLBJsd4EQ54VSKyVwo0j9FEY1Dg8uWRXQ9Zx\\/\\/hfL+5yctu+TL3RoISYXEwvTj6ADNW7k5NyLLs\\/rWcs4h8bEsejRlLzwDXPYjc1S55c4D5rNCyXnZrHAQR1IPpA8XG7CImicb8GCBSm6h593xglvF+12PX4\\/Vk70SO8mJaFnlLjCtkQBol2yt0RGttfSz2F6G7R2xvTRspdvN0k7XeZHP\\/23lMzt6dbCB8LUu1CldZtjRDmrYrBs3DimR1s5NE2kX\\/KTZ8n8E1D5yQeHVAEt+oeBqTG7\\/dyYc9BZIt3poZNCWoDFHHFbLVTNoa7Rt+dR0TJyjjqpdiWtxgZFKQ41hSSsMSnN3kYk2XhUg8DdFMZBKebAUU0HWXKWAAPT7dvngHPoKpukNtqbS4zoLDVt3Dy0IWapjOkfL\\/5kvOX1j8cF16yJKbsvit9\\/617RNvTTaJOjtfuwNI46\\/rSqs2ubIiM9A3QQUtvkmxXmH25WB6GeemChNfGrzJH07asLvONt7NbPpAp1jJbh9vmxqmuR+pq3xTv++Jo4+cwz4g1n\\/2mpxcay3gxta+r1iWZr3pjmouUFdZ77DQsd2ozmH+yoCxcuTHk8F5HmAmefzVAiDhYLnJloNwTW79scZcJZAK7l4rsOvDgdUK3s\\/eIXv5hq8CDrydMQXAvTlIAC5hbaAO3XPm0LC1eh3ZQSnymExmtljRdNEB9\\/fEl0zlTD+kcejkt\\/+O\\/xxNNLYq95h+icyvM9siLdz9PaoZevfjYefPxX2niG06Q3C3JUG52qROxoqrpsobByrCw9WCATlpKoN33ozXH0EUfHsoe1sHqmx4I9piQrtq\\/uzhqMRJdQVYQmXw+M4P7775kixdOnzU\\/mPEErosSkCYg6k9rBYuDZ3S3X41etO\\/RYe7xzEILHz+ieKh6RKOGQiGbam7rSmNHvvEuFqOtlah996NHJhz7zdW\\/QvT4cK+57OD4n9g54rvqeqpNZqSogbYz1NGTahFP\\/BPn16g8xJhMb1beLGr2c+543ya+\\/ImobNySBQ\\/43K2T8r\\/96fVz+K5m2R7WUDUtplNmnJpWd7f93ajojsxE+QtV5eywmJQ\\/E5FyUhO+pNseEtMniCgIHcAwly383hMlBFgSOYAJak\\/Pht2E+UuZCIS05RsOiuEeqqzF9brzxxnS\\/53\\/9i\\/H6k1+fCIPa2qcki2Sz6txGhADhMywaooLjo2Xl+1BvHWPUeV2dT7EeCdd+0TVW1g2ouEYRuK4oPVXt5i3SUFJv0+SfvfqVJyQq+le96ZWx5\\/w5DXqvPffqTjtz36AEXK2Vp6gPG123ZtKRlbrZma3xw6t+EKvVew6C2dfPPyYe\\/cEtsfvJzWkDQcux6TEf0GQgaIDGefbUEqwOTLdpaNMeQfL4OkrsFIG1Wk7VR5AGf51xpw321OkzBKXSszYvTcnnYTFfK\\/YhjUe3yr447th94+L\\/+Gq8+x0fi4vuWhmDX6\\/F\\/3jX4XH43A2iJnxGGMiBFBjZnWHtnhW7z6SJFpvv6uQ276IK\\/A49\\/8dPGYq3nnRpLFfPrSHtiUMyu5eu3zsukDBfoTZbU7t3i5997eaY2bMnlKEKtLQnRdfqFmFJjBGEeq43hv\\/\\/K3QIgZEnFrgcoVLtvIOmIWdG9NFVyzmnhxEnNh+9ALxw8iYj3nExJ\\/ErCZejBXiPlACU7EbRsAOyYAg4YP5xXhYVpjERrjapOEprKAthAX\\/wj9+XIG+b1g3UK5HrkInWkn05SVTmiO8tXOZRex8Qxx\\/x2jjskONj1qL9xZlyfyxb+WQS1t3ap8dpEu79jlzU4GEcGy5PxeO21ZPIUyVwNG4aFb5wigI56gyV3Mlb7ro9kTUtW\\/qs4GTDsUhr57Kr\\/j1+Nz6Rym64BpykRHbRdtQfImSMCymFHLTrsXMDlpyqzy5ALmj+HOfEqvHB2L33fedFXrJHQHR8qAw0tagCQhCIpHGpieT+r7\\/+l3HAjBvjkNP3r6OKtuYBbdzblPLapAP+4N3z48xT9lErs2tjmoZvo+ZjxdKB+Ozf3Rf3PlN6BvisixcvjGJKNIqAQRu1Nv1fqOkMHmaSrOFydIgp8vA5WAAEWdA2eVmFBata7ez3ERTC3l44NnUQWkxJqhoQJBYB\\/hrCwiR84AMfSARFVAob\\/pTnIF\\/+8pfHy\\/c\\/JpX3rF69NIXeL\\/v+ZfGDf\\/9hPPHk0xLETlEmlvVxiVlKCdZZU2bG7DmzlXA\\/LJnRr37d8XH6GW+MhYv3K\\/3NHoIppdf3sqNfpZV8chnYqV93IHWJGU3YwnYsgbFpSi2IjXj62pLq4pGWWPrkknQ\\/\\/RvVqEVRt7tvvyMeuXlJjCztB9yU5P2p6aWpx0aCwBFBZpyhtiB4RPCEAypDkEF0KSLF4rGzeehNDK1uuBSaGBM8Z8Tm8wRssFAYY1fvtyNgIuLtn7lLokyYIs01RWZix0b9n9yo1umdSdscceJMRRa\\/ER95\\/2fi\\/O9fo4qJR+KM016WAijtop9YIR+Qc17WtClWswTEbo286CPxvjPGo3+zBE6dYH\\/S+9q45LvPxg1XtcWK8fUxPGNdXCDu1Q\\/81u+ULZc2o+ZEo9g0lJpqbq5rtK7R2fUUQb2Oj2hyc9Zu+aU4tOAT3lssvoVBxNt7SVsUWxrmbv8lISs0oel3aZxCwNtCELBCMCmuWWhyCx8SgMbvEoBCi6HIDyW7CyWxC5EbFWrgmN6TYDf+riryQqj6xrW1mxbyDQuZPYUWUnrPP\\/27BDr9roWU7pV7vPBfvlV88hN\\/Wey9aK+io72lKMm7m\\/WzXZvmVMVQpgmm25Nerz3ylOKOq+8oivW6gUE9z+ryZ6HHGhkRJFcVlkMjvKF\\/FH31V3+xeWhNMaCfT218svjJbVcWX\\/nnLxS\\/\\/a43FKed8vLigPkHFrtO3U3wCt1nBxSa3GNr0qszezqK3edOL+hlP1v3Mj069Yqip1mRh24xqO4yNT0PzyxzulBapRAMLD1fKhpqbU0\\/mXst6DTOHBLSxhxIoAoFsAqZpumzon9IYylh1fPUGvMka6ZQkKwQLLAQNrRQkKaQ+V4MPLGuKDYXxQY94Ub9sknPubGm9\\/Q\\/vVmOz8aBYo1+pJem+XfO+IPiUF3r7EP0OjyKT50WxYVnRfGNd+hZ9ggaQQimwhi0FqfpM3d+vafo+3YU16r94anKfohatJgR+xavOfSdxY9vvbXo5TL94+Wwj+rn4EAxWgzpjjbptTa90t+4F9YZr6H6NO34sUMyozRNGkdBDosXLHTafQvtfs8RME8oi5ff5dcVMhkL0bcVyg0V0hpJSHJh2tbv+XuqSC5E6ZAmVj5eoXZajYn3opH2KhQ1Tddlwb3tbW8rZLame+GeEHzumxfn4D0LnF9emHwnfz7l+54jsFxDQZhCQZq0+PKFm28c3lj8u3zNQgGNQpHUtJil4dM4cX\\/8Ln8zLXZplkJETYXq4Qppq0KaKf3OIpcGT59jkVefg\\/Nw\\/6qYKEQ9mO5JXI3pbzy7x0PmcrofhIhXfr+MOddiXSipXwjEXMg8LaTF0rjzPCMjW1Ynv\\/MdNkT50IXSH+k5ff58M\\/X3JxojAQ8a68hrKR\\/3\\/D3uSyCIxr\\/FFleIWTxtJBOdP7\\/ffLPP38\\/vLd\\/M\\/RmBJwr1uyhEwOUx+7WFrvWFdmF1UrXaZce1clQtg4oHvYHZkSe+HfWaqFCy7ANdshJTcInpgnkDyxiQLt6HUx+UhblYMIswm8hHkfAmXE7SHK5L6AMalcR1v8QFuHmhK2kDfsdcBSvKOUlxYFo6KgrZKL4h90NFAgh+\\/k0esYqSyfNZBDFInZCQJkjDOQkygfiHa4QILSYgwQ37ng5q8B7\\/xj\\/j+d1yGtOaoAVBIOfPnNfEVyIii+lOVTfPynk5B0EpfFkCSiBkjHF0fs2+Ez\\/x1ahCJ8muDSyuvvrq1DXJz5ZjLu0OAFrApHVjkucrgnaSnc8ZegaRK6awmQLy3KHhek4PEThynhUAAK6D0xx2cZwWcfEy48MawZcnrUVQzc9gRmcCcNwXAaicaIvAGflOfGGCRZjlL4SKr\\/XFUjUYH2kBpHwEKgYAtbmfxGDkfBuONPo8wK\\/I4UHNgLABVSIalpq\\/azAYZBYJhKcInJO5vEgHAK7ldwcNEAzTX+O7GPLFQILOQBDIxxHFdEkS98i1CcDce++9DVJaGigCZ4NhC78QPCOLlvtH4OyrsnAIzxOoYTKgm+DzJOMZI4QUvCfX94L3mOTV2\\/49D82T2nAggzHj3hEKxo0AD9UaDlyBqOGefS4EjfkgFcF5GVPGhnGp9jmoJrm5Z+BxAKURKAukSWhzWKD9b5MKPx9HavVvBiVwr9AwIuRmlK6WAPH8nlvmgPmnR6KBEd6w+A7vcU8Joqd1BGs4n2eu2KQQXPLAbF48A\\/NFBc25556b5tjpEOaCuWYM2ShhCWfjs0J5yYWOiXcxaIrQCWqFIHAzSL93FB6YATYNXBVWhMNNLokFjoDxc1tYT85DpMvEtQbbks+Tb5c+hzPPfRAgoWyIhclkEjpHYyAIfId\\/57yFDCgLi++Bw0QTMUEIKMKM1uQ++TtaglpCNBbnA0bG4iWFAKKfPCALgpQH980GwIJAyHJ4VbUI14vWmtvtm3ONYGoECwUCjBYz7wl8lNyHQQamRnTo39cwODmvrMjrDo1xzZnUEALnWG3ZVDfhPIfnTcNVAhP153YU2kLB76wbItg8E5Fmaxpfw4l70+GRCrK28kaQa23mis8aOIFw5X0zYKEjf2kiJ86JpeTSpzwwSBAJFBPBOb7jyvtJCaTgTOOga2AKPXTy02w72w7GLrafIK1SaLcvhIYohPgoRFFdaKcoJBRb+VPY7bbd7XPxwm+S1kjOve1uzqndvPFZCV+hnXErmz33IwjA2F\\/MbXjuV7tdIQ1VSAM1romPpEFOPpfvJb+\\/3E+0HyhNkII7nFPmUfK9fGhnbYyLfR0fjBNjh+81kU9bfaaJPoMfwyEtnfy43B\\/Jv8u1uA73kZ+n6tPl7+Xf57x+374P\\/87f39bB33NfK\\/fhmZ\\/8OqwXacyt1gf+aO67CsPaGLf82rl\\/LYunkPWS\\/i3NlPw+fGPPJz6imtsUampayGRMPiX+sg+vuXxs8OkITsn9mLxAimzitHC2NcgMJIKo0v1C2i8JjYMYXqwOaNhh9t\\/4mQuh1HcjymmHnHOzwFnsBDuIhE40SAx67qTnDjSCJ61WyIxoCL\\/vzRPLpE\\/kwOcvgikEGYT8KGQapyihfLQkqPzUztoQAO2kDeHwPUwkQAhrPrZ8hmfJNwsv0jxAw+\\/5RsNYcD1\\/L\\/9bft1c0PKNyYuX3\\/Nre4yrAbFq0KEqcBb6aqDJ71l4ORg3R7zzgJbXi9JBz9k8eVaZ2Wkty1VJAR2Z5SkgxSGtV8gnTeeRBZTOjxD4+970uE\\/PU\\/Vg3GXNFEqlTG70Mt9dPegsKOXG0q4h1dzY\\/au7Uy5U+e\\/VCCgCIJOpkFm31a4tAG9azHyO6J3UfZos34cXir8jR7tQMKCQE1yoR0Khcp2CAVCAYauNACERvjNpcCYkvx9POvdlrefnUzCkkA+bdmauKVOy8R3Oy1gQ8VICOEXa+LcKeFM0tqpR0IbVRVnVDPw71wrVf+eCWN1ovMCrGi4Xuom0kBf3RNG8PPKZWzj+6d+3JXD5WsqjifKtGpqouuHJPWhYV\\/mcC1+aotvyX1PE3J+Xqd8YIzYMIqxYNvLNkyD6ubalrbmfXAgZl+xzkxO9xL7FLsYJJTpIohmfCH\\/H9XA5K27eQsklO9XWSvn7BA3whXB4cWbtD0B6QySNIAhBDSKWNBUxVpDgC6gLIl+gUBwU4fPm3szZwrD18YuIVuKLUsSKzY4Dn1ej2\\/HnvgjGOLhD5TlBDKKpRDbxJ\\/DHDArge0RdjXlMzMTyXXiP81B1z2dgqMaPxGflnghG4U\\/ih+TjaFSP\\/RNzUvJv+zz2Z6rFxTnvvsEHrsifKJjjCKWDXqZmcLEv\\/g9+pFth522Tc59wIh4UVxA44s13Xelgf5CgUE6vmM8Hn3f0mXlw4AZQPOfDtyYCyVjhGxJBN+Mb12HNEBQyQZaZBOxf5t2ePAd526w88DRpPp3C+ClvZfXvnNy2zK\\/cpKzmujiHBCwlsP\\/2b\\/82+W7euXItQKLW30Fr2C+yPa+QcdJCEyXAc7MVex5NqfRCIaxlOgfmK76b7yfXbtaC3CM2P4lz3semR2vNprOI\\/i3hLbTxFELvN57X\\/gJmp\\/N8fp8cGhqQAy1Mvs3f49rq39fI+Sk4ku5VKJNkeuYazOMzkUlX\\/YxNJ5ua\\/t1\\/zzWZtZA1BJ\\/FX1XFffLL8Y\\/wlfDv8a9zv3J7vl3uX+auQH5tzolbUrWG\\/G9Fk9MzW5vmuUDGVUGlQgW7E\\/qSHiuejXHGDeLZ8zH053OTfBtjPDmajggQWqXKhOtdwDsdO0vee46dkhArWoVIEFFB03wbesQOx87lXRcNgcYjZE3u70Mf+lDauSJr1cuORAQRCgaiVWg4IohuOsJ5iTSRtyLShcZCkzAY5HeUaE\\/h35wLMydV4t4gUSUNwQ5LdAutxS5PioKdkOge1yDN4H4BPDu5MWBoaFxrDl5oX6KhnA\\/NnDfF5CB9gsalXTSQLTNvUTVA+J9UB\\/eAdiTPR9ibXFw1auid2\\/Pi6ztFwnibn9QQOkcnnTtD+4OP5J6ZKyKzRIzpE0j0j3GwFslrF3ekOYm1ieeR37k2mgoeHTg788JmW0dEmaupCCwKmKyZHwp1rckdPcU6I3Jt64HzUeLE3OSRYVfQu9yJ7xseV2UknzTspU0WL8rchHArYh\\/kQlDlLHgWCwlJ13D5IRlgmzhue8W5WXD0quOzLF5yI\\/wujZhMMsL2hG9tPnIvCB2LxQeCwORRJ+fFwEJnoMFmsqA9iBY45\\/9cSEuVgpOx5NgwrVjg3CcbCOYKAsJzYG7mLNSYkJ743KxGaAjvg32s0nPzfRLMpCNMTcjfyckxHix0m0suz2GxkVtikebnsvnkxWJhy+eHe0CoWJBsbmwSCCMCx72xMZGv45osbPKDXBMqCJLw\\/O4kcXu9j8L22I8Z67JI9bkFsXyfnBhz6fPl6QgO7s+biClDSBGxHsCdks8l30cynwS6e\\/R5I0YBcG4S3TxHfr9Opnsd5HTyOah+Us1L7foNM4ggSR5KR\\/1jFhCCla9TyLdK5iImQxWOUw0A+ADOhSPsoAUmIUGIPI2QpxZsluWBD0LDQh0kM8gBFZsNhJEJpNhUsWnMvzGHfR6hD1JkkmeQVkrfIWqqnTT9XUnwlP4ASwoukRQDZmhunmpSG6FvB18cINDCSqaaQ9j5s2mRp3HEbPW9MtY8ax6kqqZXBOZOZl9uThE8kL+dnoG0iscfE460D98j+ADsi7QJ5qzHizkiDcF3CAARlABqx3e0oW0FG5so8LOjh01bn4dACtA3B7o8x4wN7wGXYx6dCsCMl49dyD8vlPNNa4\\/PY2bmUeH8yN2YHKJXTcX4b9sItEyOeWnkg3d0IEzshGgxnFOCIJhvhnTlVQB5n2ubNWYIRhNhthAsQXPYlECD9NY5tW365ISxeUHsoYcemtAY8Pez81kDs8uh3UCMYNaBfMlZrezkoz3YZTFhMR15jyAHuz2fQ4uiMdBwwIL4Ozsjmgn4EiZfXk3t8hlMSN8zzwuciHOyM7MTQ4JEAp730KjcH9fhvJjNfD+ng8+LUBkDjwvBJW2gSVvxLJjEwiMm2gbeA23BuPBsmFvMF5\\/n72gILAha\\/WJy0zGXe+Vvn\\/70pxO3C2gcSrDouEuwqkrDvqMM0Q6KsD7QcIwbARC4Qhk7NKqRQjn7tGGGrBusCqwf7oH1gdsA8ZIEMIEkGEvMdH8G7UcQC\\/YAgmC4MTnqx\\/0P82ew9s21Xd7Ke9I0nZpTFILDJBAzWomwqzVZ1clnl62CT3F0tTgSgDkPX8ucauz67GQ5eJrdPN\\/Rvcs7HUEARCZo2r3yXB2H\\/M9CFA0ph4PmmCg94d\\/RdAQ10JQEDggUkLrA2VZUMWk6di0t2gRSJrAiQU8BFLFVJxDxBz\\/4wfQchLZzTcrOrcWbUhh5wpyfhLAdzHHe0j+t2Qxurr4czOFFkMjPz9iSJ80\\/wzlJtaBJ+Bzzh4bmXtF2KmsqBJXaKqXB\\/TFnMpXTOBJcsCbMtZTnuQr6nujIAzXk5AhSYRHkQTkA64Cafd95cIt5Z+3y3TxJT8CJlA9jhgXCMxq0wTrFOsH6kIA38qROu8hdSaAGPsczen4c8NpGamVyNB0wHXwbghfWJDmkyDQKaAB2B3ZzIF\\/wdOAzsNugDQG32i7HFwH2Y5ua3d8tdvl73m8u58Dkb4SF2X0JyuQFrvh67IZcH\\/AyuyABE+6bnTF3zM25aawi2ob7Q6sTyIEq3DVlqWJc10VzcD4DnvkdgDbnxx\\/C5ySMTb0geEwsAXxMA8P5nFt4oUUYH4ejnWrB13KAgr+D5zQsjvt1iyoHBvCD+DfX5fuMKzA0AkFoSzQZzwb4Go2A1jew17jZausy7pN7BOTLM9pyqELYjJ3ckUAKmoXOQlwfDW\\/4HN9lLLkmwGSnR3LYodMOzAlWCEEVXx+YINqS99DcgLTxn8HO0qeC9A5aFbC5cb+MC3PFfOIXM8cU5eJDc0+sLeYATCsWwgttkfWiAiluzJjjF6uAVCaXBUIRJA+Pmjean8AKOEEmjsUPvpEcnAUsjxx6oHO6BwseOTzQ\\/phmjtQZv+fIKaYRE8s95DQOzie6It1C7YCKK8jJP3Jv3AtmKyStLDJvOJgpfMcMZ+BHeWHSsBkgbGbTygl5bdYwhoyFoEWNlmE8B6Yq12CiwbY6CEPQgwAMph1jjIkIrpPrEFXkXhA45z0pXGXhEUggvwZ\\/J8Lm+cKE5P7IsZadb4qtInM25b2RmSMzxzpaSM1bUz3HRAfPixAz7rgSCFvOws0cYW4yZt4Q7ZrYTeE65IgBIRMUI1DHvSJkRKkxMXEHeH7OxRoEfE6RMnPJZoMSoJKC8SYKTDSTZ2KzwtVRbCJFbFk\\/CGLeKHNSzcuqfkU9Y9ZRI0auTZHKrVAdNt\\/4iSNujCTqGsxkNbeGKWGzERNuIgQLphDBgWr+yYEaave4j6opxjVyx3yiXB4\\/uU8CDSBtgIthhgHxoliTIA\\/mJ1Ak6vUIooBmwWyjgFP+yDahT1WYlnOQmK1cU2mRdB7yjjbbHPiwKc5Pxo5xxPTh3hS9bOStqrkvTCnyoJhLvEeggZ+cf6LAB+\\/53nJoVDUHV81l+X6reTGbZbzPPXJOcmh2I2w250W2DjZVXYjqmsId8OcJ3vGszkHm+UfqAJlLIIxgNqmBBKPq8xGAcWBGqZC0doxY4u+4QqChfmPmJTssqp96NdQ7O4XzSjYtcxZoH6h3TAKbK4TE2YmdC8t3\\/xyZwE5nWj4+Q66O2jk7uTmKnQAEmgPthBll09F0fDlthMlVTY6UO\\/mYw5jQaDKCIZAWEdDgfYJG7IjsnmYrI8DAjov5kYfrrYH5jJsKWoP7ufgeKQ3MR7QzZh4mq4MUeV7JASfGCBOJa5Dv5D78uZzhi8+zszNemJ2E+Hmu3IQ0IsP8o3YL0BBYI7gCeemPw+k25X0ekwq7g4+7Ijnv5kaU5PeYH37neb1enBrg2UC7sLZcz1htn2bz3AE2foeiA81P4Agry\\/lcrk\\/gi\\/vhPGhAd5wiYIS25HxQM7KOySV7rbknhomO3fUpbw45KZqOMLpD63mIPQc0V18ECUDze9cmtG3H2GHgXMs5aJJrH7QJWEu0ar77soODfST8jobdFqYz3zXzAEq+e3rXrOIuceoJQxNYkflYaOKSlgOFYq1VRYdwj3bUnw\\/NnwceclSIER75s1aDRHkgqoqY8N98fv7twIIxl0bUGx\\/Ji\\/cIprDTo7mxKBh3rIeJtGKVWoNr5PhEPyvBF9A\\/jGWu2fIXASgCO1gReXqkqulyyyVfdzITU7CEdAspEtJGzNdE412dL4Ipch8ShthpEZ9Xft22UCmTA3jG9JmIa6S6sD1InNs3ywMz6P68P2NByQXBf0MAMbtAjk8EMcL8A8iMWZZ\\/Z1vQtOp1uN\\/qhPr+2FSAjPHMRDOhAyCCR5TLEby8FMRodiaOnA+LL8\\/9VPNAjpBNVHa0PQiVBTEX7IlQ\\/xNFE+XbJTMZsykHD3Nw72w2hvoxrphj8i+TKVs1S3OTuQo\\/43kYHxY+AGMA4lWTnvHnhZlJBBOYH7lJXtUcZpXnpbpe2NyJEjN\\/\\/CT6CQidKGe+SVR\\/etz9kygo48P9cV4BNZLSmKBkanKEjnB\\/PgAusZmoqoDSGXwjHoaSCC5qPw3ByBPGE3Fh8BNb3WFbBskPzoJ1aJdBYnfbVtVCXh5S9elcZpSnDSyMvI+9j2ZG4Cay63k2hIkkMv4CGpDFRcmRTLTGokdDG1taDT+j1XLNwKvKQZL7UPw+kaDl36lWAPi7ThKT+kEzkPznHnOyIZnwadF6fCh\\/wvcER+pz58\\/lwxuRz8X94EcJEJ78cNcfOh1S3QQJ56uPXvpbnkKp1jHmv29rc\\/X5mXs2elJcrgapWgS8bFn4ueB5YbPl+6wJakAnwJZOjtCx+CYijWEw88AHCAY\\/lKJESSgmGqAqoiUfSNAvExVVenGREyMI4RqpPFjCYOUauBpMqU581Szl75SKIND5zo6Qe6EzgTjg7IrkhTCN2NEJEBi1IdhUWuDk+kB9YKpQj0URJAKQaz8WKzk0TDpyV4KBPSdAkgtcLrz556rBkKo2gjWNg\\/knmJWbx85tAui2BYC5xUZS1Yq+57zmDs3G9Zlznp3iZUGttsoVeozz3CNaDROehcmGR2AJYfdn8u\\/lm2gOZge5RA7VG6dzel4fzD2mMxsFymBb9YDcP\\/PM+LNuuR6bEOZn5TuTI3RiCt7q4auCwsMpQNLYLdg1vdg9GPkA2o\\/LNSSTTC2dF7ZNGi82olRmjsp9yzyBPpHGm0iw2CzyZ+D+qZGDQSvfxb2o2O0RIOq3eE52Z+V4EqSKQWWR5BUYTvC6MJaFwbjndXUWEJLkfN9+LT9JvgvY\\/JyIXL4R+fs26VzPlhew8jyYxfZf2AhYSIwjz2lYHrAqTGrWBAuZeyYiSwTQEdBck+XVHtwHGwpjwYaTQ+y8uXqeGRusCBL6XIdNBp8P352\\/s0HxXnW+qlqP+7MQMndseLn15XXh7\\/E+7gpQO7QX7AfWcrYC8nHlPbQ1zGwogUrEd3KEjpusqngPJA+mXFK6MdAZoDmqTnAucBOZCzjCPORElANMOvR73jWrE1D9d47oqAZMqveD4FIBjmarahAOBARUCudDyAjTgzARC1USIMawWhZUrYTPr8nnMdkwS22a4UdVCze5Ht9FOLgH77QsfBY7dHCU\\/eT3Ci8oGwfmLv4U76NFwJOCR6SQk\\/tmMaLB2ECq2EnGAD+a4l9+VgM5eQrDWE4WFf6P4GsT+vn5OgEFQ7oFoWGjgQYBLcS4YTUgEOBAHSjJg2BG7FQFEqRUHuqvasVtWT9sSPh91fSTxxkNz3g6TfUb4b2cyLxk16Q2jF2CCCdV2PmDbStYkWsFolZMXtV88k5NHZud26o\\/ZvD1tuz8fOL8HcwXBIgJ9sLzwY7PAiVSCZDZkVEGjsVHdIxFgr\\/pQUVw+QzPjqmdC3y+w+fktkDT0Nw46uykmKjVBet\\/AzfLaRLYhAiG8DLvicAGW40pQSa+Q54KCBrPSnABzYYQw7+JkKBlHMGcKLCTk9FWgxEEl\\/B7oddgDBwwYZHze3VzZtNkEeO\\/MVc8M\\/4WvDf8jc0P8DXCjvuQQ90I7PC3PChjq4D1ofTAVmOcr4Eq36mjn2hbrCtDxyaqvmesHPj6jQhd9WFBzGPDc\\/B34w7zKgAPgKkMci3HDo+GnAifB8kp6YCJbHsL0kS7lwM1uZD6+pgwaBkGkuBGHrggNI6v6GoCruFKAc6DEBIgwQTj+wACchMXX4RFwULhWtxDPvkTbQicn\\/NxYLIitHwHYeB3LxLGNjd98JnU5TQlvAlWYNZ5Q\\/Ezo\\/Vyfw3BIxiWk8SyuZAWmGj88yCPE9+OmLJZENnEZ8ufMY9GY8qxIft+eBYHyBhrtC8mN2PKePE5NgX4TPAtuS+S6a5q4YUfinBVhYrvIsA5bpV7YH043pCnuTwXfI41jD+O38bG72fGvLRJ\\/RtLGVjovEvwoPgKTAQaLneOJ4o6eSD8PrsLwYNqSJ3dmUXlCuKqP5YPXl4yU7Xn8+szsILzJEGuhvExv2yeVJmoqoEWgMQcLF5Az0TmVB2RQNcMrAHPMDXnz+4QuMuI8mp6UhIEODDJ88UAuQ73xHdx7HPNg8CzKFkkLDbv5Hzf88A9EHWtLpic0CiPhE6EUrF\\/WKW9h8K+asGwuL0uvOB9X\\/4smx5jRxkSGpiND63HZ5k7ooZYAFwPf5J1RSQc7YZlgiYEZWMTnvP6GlTlWxi5Tj5vz5dGYuOnIp3fiTyzqdnFyX3m3wgihZPk1cagTCgRAV0iDdHgvDSw16gHoxeMLCDrD0YOQDHoCpe9kPUH60bBJsDcHINJSUVONJrjPfMiRyNRjOUDnUE5DSgYQMcuzeAcgKHBOFL17dIZI1yqSAhXD4NGoZKdv9NPG8AsGD0+C3qF6wHANkrH4FojKMx5wk8X7gIm5p4BTVO8SimK0T+U44AHNImskR9gJ7kmSBkKhcFdAvqlLRYgYjd5dBMWo1XMU+KxM0FrDl7Oi43NleJCTtAtELdSBGwCXJ8LFBFdmEBwgF3lXJwHrCPlVRwgd5gH0B+cC9SLe9GD+AFZxHiytow0AR3E30CQ8BOgNBw3cKa6MNWlZnCwcl3AzQDfeRbuy\\/Pq9Zk3FWX8mTu4NOFTzXk2mUOjaqrdaCcF8MyNIFjcFFXETDYERQBCqQ7g4fPqaYOLec+wGr5L3RxV3Qiau4Hyk5ow6reA6eSQLX63wPHvvBedAbGGdrGI\\/B6LkOpvhCR\\/BiaBxc19Gwbl2jQLueFbPqchaggCAgHkiA2HBQJMjCpyQ7z4rqFobCqg1vNn4XlZeMCyAG8DJDcEC\\/oFqjkYHyaaBcbfgGUZ2J3THbAIocBgUVOLRsU61Q0IK4LJd1h8XCMn\\/GXBc+85xKwqcDkVPfcGiJgNDNhaDsty91zGCIig6wo5Pwh+vsd1oXrnfgG+81n+zk+TBjFPjC9QMEDawNH4GxA2KgJY\\/FQSMG5c11UGeW0ldYNAzfgcY8ZceZM1I7lJlbyp8mx8HsGjjpH7Y+NgXGAxYCxZKy9G4GLrTmq\\/\\/gGyG8Q6u5DUZmPnsLBYm7gUgglhYhhACgnBvRk\\/yaTCh8JkIowsJnNgmIclF8B8h2LQTFFuHCE\\/mSSqAii4ZILcc5wJRjOBLGdxexGbrsG7oUtUzAFjLeBNg\\/fBTCJ0VDPIPEplIfRwoIssaHfGhVIgcKeeLOMROSi7YTIRML7n84owJyHiWTxQMbCpYRUwLt642IDMBMZ48F0Ei+fgejCUsdOD6Ac\\/yiJznwQj+lnwOcNylfuf8aJcyFwuWB4wsYFtZHzyQlC+y\\/1R9YD2RqBNCc+5PNdoOSgS2Gg8pmwWPAPWAfw7CC1VAy4l4lk5F3PGQYkOGxb3DfY0763HddlQeWEdUIGBQFkbe\\/64RypB+OnibMaTNcN6QVvDt8OYURGB9stbv02q0DFJmAPsoCwGALr8ZAfyLs\\/EWSuZH4SbBYQKQBrQss04diE0ERoTU8HlHHmFcV5Dx+T6wf05c4HYjEUYWOxczwBc1+UB\\/kVQMMm8+5mMJgdEu\\/Qn7xybX4vzuZwF3hJ2aSYGYWfhcU4mDg3I5HuxszAt4FQ3s4BNVc9YYe4ynmxqqmxInCxcE23JwrWGr5aY8D7ChWmFdsQ8pVJePnP6t8HTrtmrNoT0YmTRMpcsfoOQMbkAdcNPwz2yKPnJHHNPXtBch82G50HYsFqoZcPa4AX4GkHnXLYeOAB4U67k93gWypjY0L35ImhsluZ2ocSJayNU+ZxhYgOUZrzQcmxecKXAKpDPH+NEWRjClvPn2ApgXijRQgjdb8Gg9d+IpkPo8IFsU+cqlxu3UNgfYLCpXWLXdjMMJpr3EFoaYHiBMyAu0Mw7BdnGzjVdlSmKnRcNihBgIuSN7GG1wmTBdMXUy83IvJNQjr531YRZspicfAOwmc113EmWGkIWJf4jiHoqErAIEEbuA82GsNosxkxT1XmDZ597YuGzcDFPGeecAMrjkvtkufDkpDog6qGuyDss5Xyjrr7ALeC6XJ8X946g8R7ajfvjXpgvN9NAwG1peMNwATI1gNwnZjGLGj8Mc5dqCJuU9iFzk49r8z7XYvNhI3OlBs9LATTf4XMIOFQT\\/MQKQMDQopivbAZoTcxpNCpCx3rwGPBZNn7myj4y7zN\\/rhnkemwEjB+mJtZHXgUzqT4dg4kvQ7uh6kR6QXrS3WkHc8sLnM8weW6DZb\\/H9HAWhjxQkv9uAaiykFEiQ0EsmsWDyE9KfVhAmIA2E90aKbIG9dVG9tWGJ\\/zMGcNcLe8FwwvzBFOJZybYgvBwPiYOjcPBRsWCoqCURcP3KEBFGFkMmIbcM4sZ88YFwzkh70Q8JBZGl93436bHy8t+TK\\/HPKANKX3B1Oa8LGisETYD5oj3ME29IbAJeCOwpuf7\\/B0NhjmPsGAa8jsbD5sTgR2EDYo8P4\\/vx0050FJukc3nERa3znKAJvV412e4BpsrpiqbIRsB52fDIzjHOPJ8\\/J0NgnO7HI3v4mey9lwixIaB1cU5GJ+8MJtnQeMxv7gBzBXnm9T2x9tjuLVJSLQNPw3NwqJnwKhZIirFzm6+R\\/ttXsjbO38uCNZMTKTp+FgMTDjChiOeO9lVoXqhLNcTHVybBcNmYm2Cz4H\\/QSUyOymLg4mDWZpIW7X8n0WI+cQubb\\/F5k\\/ee317GyPCzJiaPZnruBUUQgNFHfNC9T3awQKAWYZZjo9t8qG8ps8mv1ttYU6iCXh2NleCIGw8mMicy4KJOU+EG0qI3D\\/2ouZ+bc3YYiKwwbkJqJgVGi3KvRE4Yr5xFah8x3zE\\/MQHxZpi\\/GANIGiD4PE9fGw2BzY5BAshYh7YZNiEEDybsDlHJ\\/fEeoVShE2EqCvuFZvApLbK2t6kMzHwkiBkTDI7TLWwNTeT8vTCjiyq3OxjUJgIR+5M+16Naub+4Ys5cs5P7sWNGa2hec9+LSYRIXA0jqOb3DcCl\\/tW1s45\\/UW+4F1A6aDJjtyj74GFz31gbiL4mPNoJywRR+j4HD4mn8V\\/MhWHuUxt+ruI0+kPTHbOwWInZYRwIwSYmbgOXAcBJ8qIlkfT+TksfMwTHDIIMgKGtuGzaED8ZLSezU0EFAHGBMbi4j4QHqwG7gFBhNEMwlk2PNYf6wLXI\\/WDl8WBIPKc3DuWEfeK5oO3xa7ORBuse+axoaCFJ03oHO15vsM8+jZFvHjyLp4WgNy0y+n0tnf+ak6OnRLzgN3buSmHsd0UsCow\\/xlH9V5y0l2nGxA4\\/A6im+4Qam1kLZYT+kzU3y1nad7RjYHF7CgymgCTFlPRHC+CbqVFzILj32gGNJV397yPHouf97Ee7COiZTDdMFE9B\\/h\\/+PkIA3wxrj7H8sCvNa9MXo2OGY1WdQ6QF+fjXGgs50\\/JiTpXiqbjfcYXAcC64Lz4cPh2aDaCN2g9NBkkT0RE0VSYnowLQueUFXPCPWI2MgZ55bg36nyzm6jn3ksmdKh7Hn6ii+dJZQbOaQIv+LzBYdUH9K63I5rIjQEdFc1zXw52+GWTLF9ELzbXkjMmV9mveRbuAW3rzYaxID1gegdHXU29YOHME9M5uU\\/+mR2l9Dazma+HoGECsgkiZJiFROcwORlHPoNg2nw0nQL3iKCwq6Nx8GfQkHyGBU4KgfOgodCWmKYsdJ6D50Y7oUkQTq6DaZY3reR5WFMAFGwhsHniyyGk3AObg4mHEGa+i1mIAuA50Z6YjpiAaDLGCa1NBJbNDoFmM2bTQyujSRkXkzFxTc6JtiQ2gFlr1vB8s\\/M65rMI7mQSE+187XztfP0arxwG1hw7j53HzmNSj51Ct\\/PYeUy20OX+0M5j57HzeGkOB78SOBwHciKE\\/s5j57Hz+M87iLgS+CNw02yy1Rfdc2vnsfPYeWzzMM1\\/SiPlMKqdx85j5\\/HSHM61phy1k6470mll57Hz2Hm8cPOy4dPlhZk7j53HzuOlOQzOSCAHB1B2BMu389h57Dxe2EF2AGsyoVtsZ1JXBJuxwbE7Uwg7j51HvKgUASYl8gRkjoJq8\\/W0upARnCC1U3mZzc5j57HziBdV+lYlQALP2QoK22Bj9wnbKXA7j53HiztcFeFKD1N+UNf3fwQYALNtZ6WQOKP5AAAAAElFTkSuQmCC\\\",\\\"crossOrigin\\\":null,\\\"filters\\\":[]}],\\\"backgroundImage\\\":{\\\"cropX\\\":0,\\\"cropY\\\":0,\\\"type\\\":\\\"Image\\\",\\\"version\\\":\\\"6.9.0\\\",\\\"originX\\\":\\\"left\\\",\\\"originY\\\":\\\"top\\\",\\\"left\\\":200,\\\"top\\\":0,\\\"width\\\":940,\\\"height\\\":1410,\\\"fill\\\":\\\"rgb(0,0,0)\\\",\\\"stroke\\\":null,\\\"strokeWidth\\\":0,\\\"strokeDashArray\\\":null,\\\"strokeLineCap\\\":\\\"butt\\\",\\\"strokeDashOffset\\\":0,\\\"strokeLineJoin\\\":\\\"miter\\\",\\\"strokeUniform\\\":false,\\\"strokeMiterLimit\\\":4,\\\"scaleX\\\":0.4255,\\\"scaleY\\\":0.4255,\\\"angle\\\":0,\\\"flipX\\\":false,\\\"flipY\\\":false,\\\"opacity\\\":1,\\\"shadow\\\":null,\\\"visible\\\":true,\\\"backgroundColor\\\":\\\"\\\",\\\"fillRule\\\":\\\"nonzero\\\",\\\"paintFirst\\\":\\\"fill\\\",\\\"globalCompositeOperation\\\":\\\"source-over\\\",\\\"skewX\\\":0,\\\"skewY\\\":0,\\\"src\\\":\\\"http:\\/\\/127.0.0.1:8000\\/storage\\/products\\/images\\/nO6ZHgqWx0AUOCGbfIoJq2mQdxCCekDmKO6fwt2P.webp\\\",\\\"crossOrigin\\\":\\\"anonymous\\\",\\\"filters\\\":[]}}\"', '2026-08-20 06:50:02', '2026-08-20 06:50:02');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_08_20_072423_create_categories_table', 1),
(5, '2026_08_20_073000_create_products_table', 1),
(6, '2026_08_20_073001_create_product_variants_table', 1),
(7, '2026_08_20_073002_create_product_images_table', 1),
(8, '2026_08_20_073003_create_designs_table', 1),
(9, '2026_08_20_073004_create_orders_table', 1),
(10, '2026_08_20_073005_create_order_items_table', 1),
(11, '2026_08_20_073006_create_addresses_table', 1),
(12, '2026_08_20_073007_create_bulk_quotes_table', 1),
(13, '2026_08_20_073008_create_payments_table', 1),
(14, '2026_08_20_073009_create_reviews_table', 1),
(15, '2026_08_20_073010_create_blog_posts_table', 1),
(16, '2026_08_20_073011_create_redirects_table', 1),
(17, '2026_08_20_092554_create_personal_access_tokens_table', 2),
(18, '2026_08_20_114550_add_payment_details_to_orders_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `status` enum('pending','confirmed','in_production','shipped','delivered') NOT NULL DEFAULT 'pending',
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `advance_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `remaining_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `order_type` enum('individual','bulk') NOT NULL DEFAULT 'individual',
  `gst_invoice_number` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `status`, `total_amount`, `payment_status`, `payment_method`, `advance_amount`, `remaining_amount`, `order_type`, `gst_invoice_number`, `created_at`, `updated_at`) VALUES
(1, 1, 'INS-20260820113918-PCSPD', 'pending', 249.90, 'pending', NULL, 0.00, 0.00, 'individual', NULL, '2026-08-20 06:09:18', '2026-08-20 06:09:18'),
(2, 1, 'INS-20260820114801-NLNYL', 'pending', 249.90, 'pending', NULL, 0.00, 0.00, 'individual', NULL, '2026-08-20 06:18:01', '2026-08-20 06:18:01'),
(3, 1, 'INS-20260820114825-2WZQG', 'pending', 249.90, 'pending', NULL, 0.00, 0.00, 'individual', NULL, '2026-08-20 06:18:25', '2026-08-20 06:18:25'),
(4, 1, 'INS-20260820114949-FT8U9', 'pending', 249.90, 'pending', NULL, 0.00, 0.00, 'individual', NULL, '2026-08-20 06:19:49', '2026-08-20 06:19:49'),
(5, 1, 'INS-20260820115021-CC2ME', 'pending', 249.90, 'pending', NULL, 0.00, 0.00, 'individual', NULL, '2026-08-20 06:20:21', '2026-08-20 06:20:21'),
(6, 1, 'INS-20260820115831-DL4IV', 'confirmed', 249.90, 'paid', 'razorpay', 249.90, 0.00, 'individual', NULL, '2026-08-20 06:28:31', '2026-08-20 06:44:52'),
(7, 1, 'INS-20260820121652-AW6IX', 'confirmed', 249.90, 'paid', 'razorpay', 249.90, 0.00, 'individual', NULL, '2026-08-20 06:46:52', '2026-08-20 06:47:19'),
(8, 1, 'INS-20260820122019-0QMX8', 'confirmed', 124.95, 'paid', 'razorpay', 124.95, 0.00, 'individual', NULL, '2026-08-20 06:50:19', '2026-08-20 06:50:49');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `unit_price` decimal(12,2) NOT NULL,
  `design_id` bigint(20) UNSIGNED DEFAULT NULL,
  `final_design_image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `variant_id`, `quantity`, `unit_price`, `design_id`, `final_design_image_path`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 5, 10, 24.99, 1, NULL, '2026-08-20 06:09:18', '2026-08-20 06:09:18'),
(2, 2, 1, 5, 10, 24.99, 1, NULL, '2026-08-20 06:18:01', '2026-08-20 06:18:01'),
(3, 3, 1, 5, 10, 24.99, 1, NULL, '2026-08-20 06:18:25', '2026-08-20 06:18:25'),
(4, 4, 1, 5, 10, 24.99, 1, NULL, '2026-08-20 06:19:49', '2026-08-20 06:19:49'),
(5, 5, 1, 5, 10, 24.99, 1, NULL, '2026-08-20 06:20:21', '2026-08-20 06:20:21'),
(6, 6, 1, 5, 10, 24.99, 1, NULL, '2026-08-20 06:28:31', '2026-08-20 06:28:31'),
(7, 7, 1, 5, 10, 24.99, 1, NULL, '2026-08-20 06:46:52', '2026-08-20 06:46:52'),
(8, 8, 1, 6, 5, 24.99, 3, NULL, '2026-08-20 06:50:19', '2026-08-20 06:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` varchar(255) NOT NULL,
  `method` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `base_price` decimal(12,2) NOT NULL,
  `description` longtext DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `seo_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `focus_keyword` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `noindex` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `category_id`, `base_price`, `description`, `status`, `seo_title`, `meta_description`, `focus_keyword`, `canonical_url`, `og_image`, `noindex`, `created_at`, `updated_at`) VALUES
(1, 'Classic Premium T-Shirt', 'classic-premium-tshirt', 2, 24.99, 'A timeless premium t-shirt crafted from high-quality cotton. Perfect for corporate branding, promotional events, or personal customization. Features a comfortable fit and exceptional durability for everyday wear.', 'active', 'Classic Premium T-Shirt | Custom Apparel', 'Premium quality custom t-shirt available for bulk orders and personalization.', 'custom t-shirt', NULL, NULL, 0, '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(2, 'Oversized Signature T-Shirt', 'oversized-signature-tshirt', 2, 28.99, 'Trendy oversized t-shirt with a relaxed fit design. Ideal for streetwear branding and contemporary looks. Made from premium organic cotton blend for maximum comfort and print retention.', 'active', 'Oversized Signature T-Shirt | Premium Fit', 'Custom oversized t-shirt perfect for modern branding and casual wear.', 'oversized custom t-shirt', NULL, NULL, 0, '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(3, 'Essential Cotton Hoodie', 'essential-cotton-hoodie', 3, 45.99, 'A versatile and cozy hoodie made from premium cotton blend. Features a kangaroo pouch pocket, adjustable drawstrings, and spacious hood. Ideal for team uniforms, corporate gifting, and personal branding.', 'active', 'Essential Cotton Hoodie | Custom Apparel', 'Premium cotton hoodie with full customization options for corporate and casual wear.', 'custom hoodie', NULL, NULL, 0, '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(4, 'Premium Pullover Hoodie', 'premium-pullover-hoodie', 3, 54.99, 'Luxurious pullover hoodie featuring premium fleece lining and reinforced seams. Perfect for premium brand promotions and high-end corporate gifting. Enhanced comfort with moisture-wicking properties.', 'active', 'Premium Pullover Hoodie | High-End Custom', 'Luxury pullover hoodie with superior printing surface for premium branding.', 'premium hoodie', NULL, NULL, 0, '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(5, 'Classic Crewneck Sweatshirt', 'classic-crewneck-sweatshirt', 4, 34.99, 'Timeless crewneck sweatshirt combining comfort with style. Features ribbed cuffs and waistband for a secure fit. Ideal for university branding, team events, and casual corporate wear.', 'active', 'Classic Crewneck Sweatshirt | Comfortable Fit', 'Durable custom crewneck sweatshirt perfect for organizations and teams.', 'custom sweatshirt', NULL, NULL, 0, '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(6, 'Signature Ceramic Mug', 'signature-ceramic-mug', 5, 12.99, 'High-quality ceramic mug with a smooth print surface and exceptional color vibrancy. Perfect for office merchandising, promotional gifts, and brand awareness campaigns. Dishwasher and microwave safe.', 'active', 'Signature Ceramic Mug | Custom Drinkware', 'Premium ceramic mug ideal for custom printing and corporate gifting.', 'custom mug', NULL, NULL, 0, '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(7, 'Minimal Logo Mug', 'minimal-logo-mug', 5, 14.99, 'Sleek and modern ceramic mug designed for minimalist branding. Features a generous capacity and ergonomic handle. Ideal for tech startups and contemporary companies seeking sophisticated promotional items.', 'active', 'Minimal Logo Mug | Modern Design', 'Contemporary ceramic mug perfect for modern brand promotions and office use.', 'promotional mug', NULL, NULL, 0, '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(8, 'Classic Baseball Cap', 'classic-baseball-cap', 6, 18.99, 'Traditional baseball cap with an adjustable back strap. Premium cotton twill construction ensures durability and comfort. Perfect for outdoor events, sports teams, and casual corporate branding.', 'active', 'Classic Baseball Cap | Adjustable Headwear', 'Premium quality custom baseball cap available for bulk orders and personalization.', 'custom cap', NULL, NULL, 0, '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(9, 'Premium Embroidered Cap', 'premium-embroidered-cap', 6, 22.99, 'High-end baseball cap featuring embroidery-optimized fabric. Premium construction with structured crown and curved bill. Ideal for luxury brand promotion and premium corporate gifting.', 'active', 'Premium Embroidered Cap | High-End Headwear', 'Premium embroidered baseball cap perfect for upscale brand promotions.', 'embroidered cap', NULL, NULL, 0, '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(10, 'Heavyweight Streetwear Hoodie', 'heavyweight-streetwear-hoodie', 3, 64.99, 'Ultimate streetwear hoodie engineered for durability and style. Heavyweight fleece construction with reinforced seams and premium hardware. Perfect for fashion-forward brands and lifestyle promotions.', 'active', 'Heavyweight Streetwear Hoodie | Premium Quality', 'Luxury heavyweight hoodie for premium streetwear branding and custom design.', 'streetwear hoodie', NULL, NULL, 0, '2026-08-20 04:29:47', '2026-08-20 04:29:47');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `is_mockup_base` tinyint(1) NOT NULL DEFAULT 0,
  `print_area_coordinates` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`print_area_coordinates`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `alt_text`, `is_mockup_base`, `print_area_coordinates`, `created_at`, `updated_at`) VALUES
(1, 1, 'products/images/nO6ZHgqWx0AUOCGbfIoJq2mQdxCCekDmKO6fwt2P.webp', 'Classic Premium T-Shirt - Front View', 1, '{\"x\":\"150\",\"y\":\"120\",\"width\":\"200\",\"height\":\"250\"}', '2026-08-20 04:29:48', '2026-08-20 04:44:43'),
(2, 1, 'products/placeholders/classic-premium-tshirt-back.jpg', 'Classic Premium T-Shirt - Back View', 0, '{\"x\":150,\"y\":120,\"width\":200,\"height\":250}', '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(3, 2, 'products/placeholders/oversized-signature-tshirt.jpg', 'Oversized Signature T-Shirt', 1, '{\"x\":140,\"y\":110,\"width\":220,\"height\":280}', '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(4, 3, 'products/placeholders/essential-cotton-hoodie-front.jpg', 'Essential Cotton Hoodie - Front', 1, '{\"x\":160,\"y\":180,\"width\":180,\"height\":220}', '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(5, 3, 'products/placeholders/essential-cotton-hoodie-detail.jpg', 'Essential Cotton Hoodie - Detail', 0, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(6, 4, 'products/placeholders/premium-pullover-hoodie.jpg', 'Premium Pullover Hoodie', 1, '{\"x\":170,\"y\":190,\"width\":160,\"height\":200}', '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(7, 5, 'products/placeholders/classic-crewneck-sweatshirt.jpg', 'Classic Crewneck Sweatshirt', 1, '{\"x\":155,\"y\":150,\"width\":190,\"height\":240}', '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(8, 6, 'products/placeholders/signature-ceramic-mug.jpg', 'Signature Ceramic Mug', 1, '{\"x\":80,\"y\":60,\"width\":140,\"height\":120}', '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(9, 7, 'products/placeholders/minimal-logo-mug.jpg', 'Minimal Logo Mug', 1, '{\"x\":90,\"y\":70,\"width\":120,\"height\":100}', '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(10, 8, 'products/placeholders/classic-baseball-cap-front.jpg', 'Classic Baseball Cap - Front', 1, '{\"x\":100,\"y\":30,\"width\":100,\"height\":60}', '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(11, 8, 'products/placeholders/classic-baseball-cap-side.jpg', 'Classic Baseball Cap - Side View', 0, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(12, 9, 'products/placeholders/premium-embroidered-cap.jpg', 'Premium Embroidered Cap', 1, '{\"x\":100,\"y\":25,\"width\":110,\"height\":70}', '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(13, 10, 'products/placeholders/heavyweight-streetwear-hoodie-front.jpg', 'Heavyweight Streetwear Hoodie - Front', 1, '{\"x\":165,\"y\":200,\"width\":170,\"height\":210}', '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(14, 10, 'products/placeholders/heavyweight-streetwear-hoodie-detail.jpg', 'Heavyweight Streetwear Hoodie - Detail', 0, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48');

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `size` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `stock_quantity` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `price_override` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `size`, `color`, `stock_quantity`, `price_override`, `created_at`, `updated_at`) VALUES
(1, 1, 'S', 'Black', 150, NULL, '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(2, 1, 'M', 'Black', 200, NULL, '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(3, 1, 'L', 'Black', 180, NULL, '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(4, 1, 'XL', 'Black', 120, NULL, '2026-08-20 04:29:47', '2026-08-20 04:29:47'),
(5, 1, 'S', 'White', 140, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(6, 1, 'M', 'White', 190, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(7, 1, 'L', 'White', 170, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(8, 1, 'XL', 'White', 110, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(9, 1, 'M', 'Navy', 160, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(10, 1, 'L', 'Navy', 140, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(11, 2, 'M', 'Black', 130, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(12, 2, 'L', 'Black', 150, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(13, 2, 'XL', 'Black', 140, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(14, 2, 'M', 'Grey', 120, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(15, 2, 'L', 'Grey', 135, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(16, 2, 'XL', 'Grey', 125, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(17, 2, 'M', 'White', 110, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(18, 2, 'L', 'White', 125, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(19, 3, 'S', 'Black', 80, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(20, 3, 'M', 'Black', 100, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(21, 3, 'L', 'Black', 90, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(22, 3, 'XL', 'Black', 70, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(23, 3, 'M', 'Navy', 85, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(24, 3, 'L', 'Navy', 95, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(25, 3, 'XL', 'Navy', 75, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(26, 3, 'M', 'Grey', 80, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(27, 3, 'L', 'Grey', 88, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(28, 4, 'S', 'Black', 60, 59.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(29, 4, 'M', 'Black', 75, 59.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(30, 4, 'L', 'Black', 70, 59.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(31, 4, 'XL', 'Black', 50, 64.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(32, 4, 'M', 'Navy', 65, 59.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(33, 4, 'L', 'Navy', 72, 59.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(34, 4, 'M', 'Charcoal', 55, 59.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(35, 5, 'S', 'Black', 100, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(36, 5, 'M', 'Black', 120, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(37, 5, 'L', 'Black', 110, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(38, 5, 'XL', 'Black', 90, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(39, 5, 'S', 'Grey', 95, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(40, 5, 'M', 'Grey', 115, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(41, 5, 'L', 'Grey', 105, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(42, 5, 'M', 'Navy', 110, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(43, 5, 'L', 'Navy', 100, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(44, 6, NULL, 'White', 500, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(45, 6, NULL, 'Black', 450, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(46, 7, NULL, 'White', 400, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(47, 7, NULL, 'Black', 380, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(48, 7, NULL, 'Grey', 320, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(49, 8, NULL, 'Black', 200, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(50, 8, NULL, 'Navy', 180, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(51, 8, NULL, 'White', 160, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(52, 8, NULL, 'Red', 140, NULL, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(53, 9, NULL, 'Black', 150, 24.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(54, 9, NULL, 'Navy', 140, 24.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(55, 9, NULL, 'White', 120, 24.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(56, 10, 'S', 'Black', 50, 69.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(57, 10, 'M', 'Black', 65, 69.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(58, 10, 'L', 'Black', 60, 69.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(59, 10, 'XL', 'Black', 45, 74.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(60, 10, 'M', 'Charcoal', 55, 69.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(61, 10, 'L', 'Charcoal', 50, 69.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48'),
(62, 10, 'M', 'Navy', 60, 69.99, '2026-08-20 04:29:48', '2026-08-20 04:29:48');

-- --------------------------------------------------------

--
-- Table structure for table `redirects`
--

CREATE TABLE `redirects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `old_url` varchar(255) NOT NULL,
  `new_url` varchar(255) NOT NULL,
  `redirect_type` smallint(5) UNSIGNED NOT NULL DEFAULT 301,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('approved','pending') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('qFSKaOYlrDZSjTT7bcaOZALZWtuixSnD9tMFVRDG', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiU2R2dDNsR2Q2OEJFYlN3ZkhScTdMZkM1cVA2Wm11dmxYMTlySFNudCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kZXNpZ24vMT92YXJpYW50PTUiO3M6NToicm91dGUiO3M6MTM6ImRlc2lnbi5jcmVhdGUiO31zOjM6InVybCI7YToxOntzOjg6ImludGVuZGVkIjtzOjQyOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vcHJvZHVjdC1pbWFnZXMiO319', 1787228688);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin','business') NOT NULL DEFAULT 'customer',
  `phone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@insignia.test', '$2y$12$RqCCi9WLlOzr.1ZiNKFJv.zdrPmoGBIMTrrEiBR7RNoh8waiFzdPW', 'admin', NULL, '2026-08-20 02:31:09', '2026-08-20 02:31:09'),
(2, 'Test User', 'test@example.com', '$2y$12$KQEa8xdQgBnFAoUU3wmVP.jlzDGaM4oJ/AROC6Xhjyr0wRFu6XupS', 'admin', '1-971-716-9500', '2026-08-20 04:29:47', '2026-08-20 04:31:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `addresses_user_id_foreign` (`user_id`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_posts_slug_unique` (`slug`);

--
-- Indexes for table `bulk_quotes`
--
ALTER TABLE `bulk_quotes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `designs`
--
ALTER TABLE `designs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `designs_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`),
  ADD KEY `order_items_variant_id_foreign` (`variant_id`),
  ADD KEY `order_items_design_id_foreign` (`design_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_order_id_foreign` (`order_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_variants_product_id_foreign` (`product_id`);

--
-- Indexes for table `redirects`
--
ALTER TABLE `redirects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `redirects_old_url_index` (`old_url`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bulk_quotes`
--
ALTER TABLE `bulk_quotes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `designs`
--
ALTER TABLE `designs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `redirects`
--
ALTER TABLE `redirects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `designs`
--
ALTER TABLE `designs`
  ADD CONSTRAINT `designs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_design_id_foreign` FOREIGN KEY (`design_id`) REFERENCES `designs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `order_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
