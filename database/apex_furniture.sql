-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 12:57 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `apex_furniture`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(30) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `default_lead_days` int(10) UNSIGNED NOT NULL DEFAULT 14,
  `base_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `code`, `name`, `description`, `default_lead_days`, `base_price`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'CAT-BRD', 'Executive Boardroom Tables', 'Custom solid hardwood and veneer conference tables with integrated power modules.', 21, 6500000.00, 1, '2026-12-04 17:23:00', '2026-12-04 17:23:00'),
(2, 'CAT-DSK', 'Executive Office Desks', 'L-shaped executive workstations with lockable credenzas and cable trays.', 14, 2800000.00, 1, '2026-12-04 17:23:01', '2026-12-04 17:23:01'),
(3, 'CAT-RCP', 'Reception & Lobby Counters', 'Architectural curved reception desks with LED accent lighting and quartz tops.', 18, 5200000.00, 1, '2026-12-04 17:23:01', '2026-12-04 17:23:01');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `client_code` varchar(30) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `industry` enum('Banking & Finance','Hospitality & Hotels','Corporate Office','Education & Healthcare','Retail & Commercial') NOT NULL,
  `contact_person` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `alt_phone` varchar(30) DEFAULT NULL,
  `billing_address` varchar(255) NOT NULL,
  `delivery_address` varchar(255) NOT NULL,
  `tax_tin` varchar(50) DEFAULT NULL,
  `credit_limit` decimal(14,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `user_id`, `client_code`, `company_name`, `industry`, `contact_person`, `phone`, `alt_phone`, `billing_address`, `delivery_address`, `tax_tin`, `credit_limit`, `created_at`, `updated_at`) VALUES
(1, 8, 'CL-1001', 'Nakasero Corporate Holdings Ltd', 'Banking & Finance', 'Richard Mugisha', '+256 701 554433', NULL, 'Plot 12 Nakasero Road, Kampala', 'Crested Towers, Floor 7, Kampala', '1000458921', 50000000.00, '2026-12-04 17:23:00', '2026-12-04 17:23:00'),
(2, 9, 'CL-1002', 'Acacia Boutique Hotel & Suites', 'Hospitality & Hotels', 'Brenda Atwine', '+256 774 889900', NULL, 'Plot 8 Kololo Hill Drive, Kampala', 'Acacia Avenue Wing B, Kampala', '1000782344', 80000000.00, '2026-12-04 17:23:00', '2026-12-04 17:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `employee_code` varchar(30) NOT NULL,
  `department` enum('Sales & Accounts','Design Studio','Joinery & Woodwork','Upholstery & Finishing','Finance & Billing') NOT NULL,
  `specialty` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `daily_capacity_hours` decimal(4,1) NOT NULL DEFAULT 8.0,
  `hourly_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Active','On Leave') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `user_id`, `employee_code`, `department`, `specialty`, `phone`, `daily_capacity_hours`, `hourly_rate`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 'EMP-001', 'Sales & Accounts', 'Corporate Fit-Out Contracts', '+256 772 110001', 8.0, 25000.00, 'Active', '2026-12-04 17:22:59', '2026-12-04 17:22:59'),
(2, 4, 'EMP-002', 'Design Studio', '3D CAD & Spatial Planning', '+256 772 110002', 8.0, 30000.00, 'Active', '2026-12-04 17:22:59', '2026-12-04 17:22:59'),
(3, 5, 'EMP-003', 'Joinery & Woodwork', 'Solid Hardwood & Veneer Pressing', '+256 772 110003', 8.0, 20000.00, 'Active', '2026-12-04 17:22:59', '2026-12-04 17:22:59'),
(4, 6, 'EMP-005', 'Upholstery & Finishing', 'Executive Leather & Spray Finishing', '+256 772 110005', 8.0, 19000.00, 'Active', '2026-12-04 17:22:59', '2026-12-04 17:22:59'),
(5, 7, 'EMP-004', 'Finance & Billing', 'Corporate Invoicing & Tax Compliance', '+256 772 110004', 8.0, 25000.00, 'Active', '2026-12-04 17:23:00', '2026-12-04 17:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(30) NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `subtotal` decimal(14,2) NOT NULL,
  `tax_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(14,2) NOT NULL,
  `amount_paid` decimal(14,2) NOT NULL DEFAULT 0.00,
  `balance_due` decimal(14,2) NOT NULL,
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `status` enum('Draft','Unpaid','Partially Paid','Paid','Overdue') NOT NULL DEFAULT 'Unpaid',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_number`, `order_id`, `client_id`, `subtotal`, `tax_amount`, `total_amount`, `amount_paid`, `balance_due`, `issue_date`, `due_date`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'INV-2026-1001', 1, 1, 8500000.00, 1530000.00, 10030000.00, 6000000.00, 4030000.00, '2026-11-24', '2026-12-14', 'Partially Paid', NULL, '2026-12-04 17:23:01', '2026-12-04 17:23:01'),
(2, 'INV-2026-1002', 3, 1, 12400000.00, 2232000.00, 14632000.00, 0.00, 14632000.00, '2026-12-01', '2026-12-18', 'Unpaid', NULL, '2026-12-04 17:23:01', '2026-12-04 17:23:01'),
(3, 'INV-2026-0988', 4, 2, 11700000.00, 2106000.00, 13806000.00, 13806000.00, 0.00, '2026-10-04', '2026-11-04', 'Paid', NULL, '2026-12-04 17:23:01', '2026-12-04 17:23:01');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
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
-- Table structure for table `materials`
--

CREATE TABLE `materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sku` varchar(40) NOT NULL,
  `name` varchar(255) NOT NULL,
  `material_type` enum('Timber & Boards','Hardware & Fittings','Fabric & Leather','Finishes & Adhesives') NOT NULL,
  `unit` varchar(30) NOT NULL,
  `quantity_in_stock` decimal(10,2) NOT NULL DEFAULT 0.00,
  `reserved_quantity` decimal(10,2) NOT NULL DEFAULT 0.00,
  `reorder_level` decimal(10,2) NOT NULL DEFAULT 10.00,
  `unit_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `supplier_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materials`
--

INSERT INTO `materials` (`id`, `sku`, `name`, `material_type`, `unit`, `quantity_in_stock`, `reserved_quantity`, `reorder_level`, `unit_cost`, `supplier_name`, `created_at`, `updated_at`) VALUES
(1, 'MAT-WAL-18', '18mm American Walnut Veneer MDF', 'Timber & Boards', 'Sheets', 45.00, 8.00, 10.00, 185000.00, 'Industrial Area Timber Mart', '2026-12-04 17:23:01', '2026-12-04 17:23:01'),
(2, 'MAT-HNG-SC', 'Heavy-Duty Soft-Close Concealed Hinges', 'Hardware & Fittings', 'Pairs', 6.00, 2.00, 15.00, 25000.00, 'Kampala Architectural Fittings', '2026-12-04 17:23:01', '2026-12-04 17:23:01'),
(3, 'MAT-LTH-BRN', 'Full-Grain Saddle Brown Upholstery Leather', 'Fabric & Leather', 'Meters', 28.00, 4.00, 8.00, 140000.00, 'East Africa Interiors Supply', '2026-12-04 17:23:01', '2026-12-04 17:23:01'),
(4, 'MAT-FIN-PU', '2K Matte Polyurethane Wood Sealer', 'Finishes & Adhesives', 'Liters', 5.00, 1.00, 10.00, 65000.00, 'Sadolin Commercial Coatings', '2026-12-04 17:23:01', '2026-12-04 17:23:01');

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
(4, '2026_12_04_175347_create_categories_table', 1),
(5, '2026_12_04_175947_create_employees_table', 1),
(6, '2026_12_04_180111_create_materials_table', 1),
(7, '2026_12_04_180325_create_clients_table', 1),
(8, '2026_12_04_180735_create_orders_table', 1),
(9, '2026_12_04_180933_create_order_materials_table', 1),
(10, '2026_12_04_181101_create_production_schedules_table', 1),
(11, '2026_12_04_181224_create_invoices_table', 1),
(12, '2026_12_04_181351_create_payments_table', 1),
(13, '2026_12_04_184208_add_role_and_avatar_to_users_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(30) NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `sales_manager_id` bigint(20) UNSIGNED DEFAULT NULL,
  `designer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `craftsman_id` bigint(20) UNSIGNED DEFAULT NULL,
  `project_title` varchar(255) NOT NULL,
  `dimensions` varchar(120) DEFAULT NULL,
  `finish_type` varchar(120) DEFAULT NULL,
  `specifications` text NOT NULL,
  `blueprint_path` varchar(255) DEFAULT NULL,
  `revision_number` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `revision_notes` text DEFAULT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `estimated_hours` decimal(6,1) NOT NULL DEFAULT 8.0,
  `unit_price` decimal(12,2) NOT NULL,
  `total_amount` decimal(14,2) NOT NULL,
  `order_date` date NOT NULL,
  `delivery_deadline` date NOT NULL,
  `priority` enum('Normal','Urgent','Corporate SLA') NOT NULL DEFAULT 'Normal',
  `status` enum('Pending Design','Revision Requested','Design Approved','In Production','Quality Check','Ready for Delivery','Delivered','Cancelled') NOT NULL DEFAULT 'Pending Design',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `client_id`, `category_id`, `sales_manager_id`, `designer_id`, `craftsman_id`, `project_title`, `dimensions`, `finish_type`, `specifications`, `blueprint_path`, `revision_number`, `revision_notes`, `quantity`, `estimated_hours`, `unit_price`, `total_amount`, `order_date`, `delivery_deadline`, `priority`, `status`, `created_at`, `updated_at`) VALUES
(1, 'ORD-2026-101', 1, 1, 1, 2, 3, '18-Seater Executive Boardroom Table & Credenza', '5400mm x 1500mm x 760mm', 'Matte American Walnut Veneer', 'Flush pop-up power/HDMI boxes every 1.2m, concealed floor cable trunking, chamfered solid walnut edge profile.', NULL, 2, 'Rev 1: Initial CAD layout. Rev 2: Added 2 extra power grommets approved by client.', 1, 24.0, 8500000.00, 8500000.00, '2026-11-22', '2026-12-13', 'Corporate SLA', 'In Production', '2026-12-04 17:23:01', '2026-12-04 17:23:01'),
(2, 'ORD-2026-102', 2, 3, 1, 2, 4, 'Main Hotel Lobby Curved Reception Desk', '3600mm x 950mm x 1100mm', 'Fluted Oak Slats + White Quartz Top', 'Warm 3000K recessed LED toe-kick strip, dual POS workstation bays, lockable luggage storage.', NULL, 1, 'Rev 1: Architectural 3D render submitted for hotel GM sign-off.', 1, 30.0, 7200000.00, 7200000.00, '2026-11-30', '2026-12-20', 'Urgent', 'Design Approved', '2026-12-04 17:23:01', '2026-12-04 17:23:01'),
(3, 'ORD-2026-103', 1, 2, 1, 2, 3, 'Branch Managers L-Shaped Executive Desks (x4)', '2200mm x 1800mm x 750mm', 'Natural Mvule Hardwood & Saddle Leather Inlay', '4 matching executive desks with 3-drawer mobile pedestals and full-grain leather desk pads.', NULL, 1, 'Rev 1: Final lacquer coat complete; undergoing QC inspection.', 4, 32.0, 3100000.00, 12400000.00, '2026-11-09', '2026-12-07', 'Normal', 'Quality Check', '2026-12-04 17:23:01', '2026-12-04 17:23:01'),
(4, 'ORD-2026-104', 2, 2, 1, 2, 4, 'VIP Suite Writing Consoles (x6)', '1500mm x 650mm x 760mm', 'Smoked Ash & Brushed Brass', 'Delivered and installed on Floor 3.', NULL, 2, 'Delivered and signed off by client.', 6, 24.0, 1950000.00, 11700000.00, '2026-10-04', '2026-11-04', 'Normal', 'Delivered', '2026-12-04 17:23:01', '2026-12-04 17:23:01');

-- --------------------------------------------------------

--
-- Table structure for table `order_materials`
--

CREATE TABLE `order_materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `quantity_required` decimal(10,2) NOT NULL,
  `unit_cost_at_order` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_materials`
--

INSERT INTO `order_materials` (`id`, `order_id`, `material_id`, `quantity_required`, `unit_cost_at_order`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 8.00, 185000.00, '2026-12-04 17:23:01', '2026-12-04 17:23:01');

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
  `receipt_number` varchar(30) NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `recorded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(14,2) NOT NULL,
  `payment_stage` enum('Initial Deposit','Milestone Payment','Final Balance','Full Payment') NOT NULL DEFAULT 'Initial Deposit',
  `payment_method` enum('Bank Transfer','Cheque','Mobile Money','Cash') NOT NULL DEFAULT 'Bank Transfer',
  `reference_no` varchar(80) DEFAULT NULL,
  `payment_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `receipt_number`, `invoice_id`, `client_id`, `recorded_by`, `amount`, `payment_stage`, `payment_method`, `reference_no`, `payment_date`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'RCT-2026-1001', 1, 1, 7, 6000000.00, 'Initial Deposit', 'Bank Transfer', 'EFT-8849201', '2026-11-26', NULL, '2026-12-04 17:23:02', '2026-12-04 17:23:02'),
(2, 'RCT-2026-0950', 3, 2, 7, 8000000.00, 'Initial Deposit', 'Bank Transfer', 'EFT-7712044', '2026-10-04', NULL, '2026-12-04 17:23:02', '2026-12-04 17:23:02'),
(3, 'RCT-2026-0975', 3, 2, 7, 5806000.00, 'Final Balance', 'Cheque', 'CHQ-004192', '2026-11-04', NULL, '2026-12-04 17:23:02', '2026-12-04 17:23:02');

-- --------------------------------------------------------

--
-- Table structure for table `production_schedules`
--

CREATE TABLE `production_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `schedule_code` varchar(30) NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `craftsman_id` bigint(20) UNSIGNED NOT NULL,
  `workstation` enum('Bay A - CNC & Cutting','Bay B - Joinery & Assembly','Bay C - Upholstery & Foam','Bay D - Spray & Finishing') NOT NULL,
  `scheduled_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `allocated_hours` decimal(4,1) NOT NULL,
  `stage_task` varchar(255) NOT NULL,
  `status` enum('Scheduled','In Progress','Completed','Delayed') NOT NULL DEFAULT 'Scheduled',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_schedules`
--

INSERT INTO `production_schedules` (`id`, `schedule_code`, `order_id`, `craftsman_id`, `workstation`, `scheduled_date`, `start_time`, `end_time`, `allocated_hours`, `stage_task`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'SCH-1001', 1, 3, 'Bay B - Joinery & Assembly', '2026-12-04', '08:00:00', '13:00:00', 5.0, 'Main tabletop core lamination and solid walnut edge banding', 'In Progress', NULL, '2026-12-04 17:23:01', '2026-12-04 17:23:01'),
(2, 'SCH-1002', 2, 4, 'Bay A - CNC & Cutting', '2026-12-05', '09:00:00', '15:00:00', 6.0, 'CNC curved rib cutting for hotel reception counter frame', 'Scheduled', NULL, '2026-12-04 17:23:01', '2026-12-04 17:23:01');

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
('zBFUWsntCUOilAcdt4LDIMRYMqdcz1cxSsuo4RWF', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJDRGdFRnljZVpLZDlNajB4T09la2tIU3FDU0x1amlrRTViQUNFSkQ1IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3JlcG9ydHMiLCJyb3V0ZSI6InJlcG9ydHMuaW5kZXgifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjIsInBhc3N3b3JkX2hhc2hfd2ViIjoiOWY5NDIzZmYyZmQ3ZTI5ZmU2YWNjMmQ2YzA4OTVmZGViODNlNGZlZGQ1MDhjNTFhYTM5ZTE1ZTBjM2UxMTg5MyJ9', 1796471724);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'client',
  `avatar` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `avatar`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Nukaash Nuur', 'nukaashnuur2000@gmail.com', NULL, '$2y$12$OYhIHCrCOeNJJB7WiMolq.SsvnmEp7cf9Vc2KMTeMai/3zLqll2la', 'admin', NULL, NULL, '2026-12-04 15:56:57', '2026-12-04 15:56:57'),
(2, 'Nukaash Nuur', 'admin@apexinteriors.co.ug', NULL, '$2y$12$QPwxYkSTVIewevLG8XheDO2gSPfYvRmD613mTSoeKILDSHdAY1MM.', 'admin', NULL, '2enJJVYGamDfTebkCUsZz6h3n3dJVF4383D7IYiWfrC11nePcPTkBK4wPkxW', '2026-12-04 17:22:59', '2026-12-04 17:22:59'),
(3, 'Sarah Namukasa', 'sales@apexinteriors.co.ug', NULL, '$2y$12$QPwxYkSTVIewevLG8XheDO2gSPfYvRmD613mTSoeKILDSHdAY1MM.', 'sales_manager', NULL, NULL, '2026-12-04 17:22:59', '2026-12-04 17:22:59'),
(4, 'David Mukasa', 'designer@apexinteriors.co.ug', NULL, '$2y$12$QPwxYkSTVIewevLG8XheDO2gSPfYvRmD613mTSoeKILDSHdAY1MM.', 'designer', NULL, NULL, '2026-12-04 17:22:59', '2026-12-04 17:22:59'),
(5, 'Peter Ssemwogerere', 'craftsman@apexinteriors.co.ug', NULL, '$2y$12$QPwxYkSTVIewevLG8XheDO2gSPfYvRmD613mTSoeKILDSHdAY1MM.', 'craftsman', NULL, NULL, '2026-12-04 17:22:59', '2026-12-04 17:22:59'),
(6, 'Joseph Ochieng', 'upholstery@apexinteriors.co.ug', NULL, '$2y$12$QPwxYkSTVIewevLG8XheDO2gSPfYvRmD613mTSoeKILDSHdAY1MM.', 'craftsman', NULL, NULL, '2026-12-04 17:22:59', '2026-12-04 17:22:59'),
(7, 'Grace Nabirye', 'accounts@apexinteriors.co.ug', NULL, '$2y$12$QPwxYkSTVIewevLG8XheDO2gSPfYvRmD613mTSoeKILDSHdAY1MM.', 'accountant', NULL, NULL, '2026-12-04 17:22:59', '2026-12-04 17:22:59'),
(8, 'Richard Mugisha', 'client@stanbicdemo.co.ug', NULL, '$2y$12$QPwxYkSTVIewevLG8XheDO2gSPfYvRmD613mTSoeKILDSHdAY1MM.', 'client', NULL, NULL, '2026-12-04 17:23:00', '2026-12-04 17:23:00'),
(9, 'Brenda Atwine', 'procurement@acaciahotel.co.ug', NULL, '$2y$12$QPwxYkSTVIewevLG8XheDO2gSPfYvRmD613mTSoeKILDSHdAY1MM.', 'client', NULL, NULL, '2026-12-04 17:23:00', '2026-12-04 17:23:00');

--
-- Indexes for dumped tables
--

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
  ADD UNIQUE KEY `categories_code_unique` (`code`),
  ADD UNIQUE KEY `categories_name_unique` (`name`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clients_client_code_unique` (`client_code`),
  ADD KEY `clients_user_id_foreign` (`user_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employees_employee_code_unique` (`employee_code`),
  ADD KEY `employees_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  ADD KEY `invoices_order_id_foreign` (`order_id`),
  ADD KEY `invoices_client_id_foreign` (`client_id`);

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
-- Indexes for table `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `materials_sku_unique` (`sku`);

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
  ADD KEY `orders_client_id_foreign` (`client_id`),
  ADD KEY `orders_category_id_foreign` (`category_id`),
  ADD KEY `orders_sales_manager_id_foreign` (`sales_manager_id`),
  ADD KEY `orders_designer_id_foreign` (`designer_id`),
  ADD KEY `orders_craftsman_id_foreign` (`craftsman_id`);

--
-- Indexes for table `order_materials`
--
ALTER TABLE `order_materials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_materials_order_id_foreign` (`order_id`),
  ADD KEY `order_materials_material_id_foreign` (`material_id`);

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
  ADD UNIQUE KEY `payments_receipt_number_unique` (`receipt_number`),
  ADD KEY `payments_invoice_id_foreign` (`invoice_id`),
  ADD KEY `payments_client_id_foreign` (`client_id`),
  ADD KEY `payments_recorded_by_foreign` (`recorded_by`);

--
-- Indexes for table `production_schedules`
--
ALTER TABLE `production_schedules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `production_schedules_schedule_code_unique` (`schedule_code`),
  ADD KEY `production_schedules_order_id_foreign` (`order_id`),
  ADD KEY `production_schedules_craftsman_id_foreign` (`craftsman_id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_materials`
--
ALTER TABLE `order_materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `production_schedules`
--
ALTER TABLE `production_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `clients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_craftsman_id_foreign` FOREIGN KEY (`craftsman_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_designer_id_foreign` FOREIGN KEY (`designer_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_sales_manager_id_foreign` FOREIGN KEY (`sales_manager_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_materials`
--
ALTER TABLE `order_materials`
  ADD CONSTRAINT `order_materials_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_materials_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `production_schedules`
--
ALTER TABLE `production_schedules`
  ADD CONSTRAINT `production_schedules_craftsman_id_foreign` FOREIGN KEY (`craftsman_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `production_schedules_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
