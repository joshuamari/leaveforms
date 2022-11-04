-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 22, 2022 at 07:36 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kdtphdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `emp_prof`
--

CREATE TABLE `emp_prof` (
  `fldID` int(20) NOT NULL,
  `fldEmployeeNum` int(50) NOT NULL,
  `fldName` varchar(100) NOT NULL,
  `fldSurname` varchar(100) NOT NULL,
  `fldFirstname` varchar(100) NOT NULL,
  `fldNick` varchar(50) NOT NULL,
  `fldUser` varchar(20) NOT NULL,
  `fldGroup` varchar(50) NOT NULL,
  `fldGroups` varchar(100) NOT NULL,
  `fldDesig` varchar(50) NOT NULL,
  `fldBirthDate` date DEFAULT NULL,
  `fldGender` varchar(1) NOT NULL DEFAULT 'M',
  `fldStatus` varchar(20) NOT NULL,
  `fldDateHired` date DEFAULT NULL,
  `fldLotus` varchar(50) NOT NULL,
  `fldPic` varchar(100) NOT NULL,
  `fldOthers` double(10,1) NOT NULL DEFAULT 0.0,
  `fldStartTime` varchar(100) NOT NULL,
  `fldMOT` varchar(100) NOT NULL,
  `fldRemarks` varchar(100) NOT NULL,
  `fldUnit` varchar(100) NOT NULL,
  `fldHouse` varchar(100) NOT NULL,
  `fldStreet` varchar(100) NOT NULL,
  `fldSub` varchar(100) NOT NULL,
  `fldBrgy` varchar(100) NOT NULL,
  `fldCity` varchar(100) NOT NULL,
  `fldProv` varchar(100) NOT NULL,
  `fldZip` int(4) DEFAULT NULL,
  `fldDesigStamp` varchar(100) NOT NULL,
  `fldGroupStamp` varchar(100) NOT NULL,
  `fldActiveStamp` varchar(100) NOT NULL,
  `fldStampDate` date DEFAULT NULL,
  `fldChecker` varchar(100) NOT NULL,
  `fldActive` int(1) NOT NULL DEFAULT 1,
  `fldUpload` int(1) NOT NULL DEFAULT 0,
  `fldAccess` int(1) NOT NULL,
  `fldAccessCommute` int(1) NOT NULL,
  `fldMRRSReserve` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `emp_prof`
--

INSERT INTO `emp_prof` (`fldID`, `fldEmployeeNum`, `fldName`, `fldSurname`, `fldFirstname`, `fldNick`, `fldUser`, `fldGroup`, `fldGroups`, `fldDesig`, `fldBirthDate`, `fldGender`, `fldStatus`, `fldDateHired`, `fldLotus`, `fldPic`, `fldOthers`, `fldStartTime`, `fldMOT`, `fldRemarks`, `fldUnit`, `fldHouse`, `fldStreet`, `fldSub`, `fldBrgy`, `fldCity`, `fldProv`, `fldZip`, `fldDesigStamp`, `fldGroupStamp`, `fldActiveStamp`, `fldStampDate`, `fldChecker`, `fldActive`, `fldUpload`, `fldAccess`, `fldAccessCommute`, `fldMRRSReserve`) VALUES
(1, 7, 'LAUREANO_Antonio', 'Laureano', 'Antonio', 'Toni', 'toni1', 'ADM', '', 'CSAD', '1956-07-05', 'M', 'Married', '1989-05-11', 'laureano-kdt/P/KHI', 'pic_7.jpg', 0.0, '07:00', 'Rick', '06:00/16:00', '-', '13 ', 'P. GABRIEL', '-', 'San Jose (Pob.)', 'City of Navotas', 'NCR, Third District', 1409, 'CSAD', 'ADM', '0', '2022-04-19', 'Ernesto Veloso', 0, 1, 4, 1, 0),
(2, 8, 'PANADO_Evangeline', 'Panado', 'Evangeline', 'Van', 'van', 'ADM', 'ADM', 'DM', '1960-07-03', 'F', 'Married', '1990-06-11', 'panado-g1/P/KHI', 'pic_8.jpg', 0.0, '06:00', 'carpool', 'Evangeline Panado', '', '8248-B', 'Camachile Street', 'San Antonio', 'San Antonio', 'City of Makati', 'NCR, Fourth District', 1203, 'DM', 'ADM', '1', '2022-03-31', '', 1, 1, 4, 1, 0),
(3, 10, 'TAN_Erwin', 'Tan', 'Erwin', 'TAN', 'khi', 'ANA', 'ANA/ADM/CIV/EE/PIP/IT/SHI/SYS', 'SM', '1965-12-20', 'M', 'Married', '1989-05-11', 'tan-g1/P/KHI', 'pic_10.jpg', 0.9, '07:00', 'ownCar', '', '104-A Rockford Bldg.', 'Lakeview Manors Cond.', 'Bagong Calzada', '', 'Ususan', 'City of Taguig', 'NCR, Fourth District', 1632, 'SM', 'ANA', '1', '2022-03-31', '', 1, 1, 4, 1, 0),
(4, 18, 'MATIBAG_Erwilson', 'Matibag', 'Erwilson', 'Wilson', 'wilson', 'ANA', 'ANA/CIV/PIP/IT/SYS/SHI', 'DM', '1972-10-16', 'M', 'Married', '1995-06-01', 'matibag-kdt/P/KHI', 'pic_18.jpg', 0.0, '06:00', 'carpool', 'Francis Martee Gulapa', '', 'Lot 14 Block 1', 'Mendiola', 'Vista Verde Executive Village', 'San Isidro', 'Cainta', 'Rizal', 1900, 'DM', 'ANA', '1', '2022-03-31', '', 1, 1, 3, 0, 0),
(5, 21, 'SANTOS_Roberto', 'Santos', 'Roberto', 'Bert', 'kuyabert', 'ADM', '', 'MJ', '1962-10-14', 'M', 'Married', '1996-09-01', '', 'pic_21.jpg', 0.0, '06:00', 'bicycle', '', '', '', 'Leon Guinto', '', 'Barangay 726', 'Malate, City of Manila', 'NCR, First District', 1004, 'MJ', 'ADM', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(6, 25, 'DERIGAY_Oliver', 'Derigay', 'Oliver', 'Oliver', 'OLIVER', 'CHE', 'CHE/CRY', 'DM', '1971-10-21', 'M', 'Married', '1997-01-06', 'derigay-g1/P/KHI', 'pic_25.jpg', 3.5, '07:00', 'ownCar', '', '', '', '', '', 'Bayanan', 'City of Bacoor', 'Cavite', 4102, 'DM', 'CHE', '1', '2022-03-31', '', 1, 1, 3, 0, 0),
(7, 30, 'ABUAN_Christopher', 'Abuan', 'Christopher', 'Fher', 'fher', 'MHAH', 'TEG/MHAH', 'DM', '1975-12-06', 'M', 'Married', '1997-01-09', 'abuan-kdt/P/KHI', 'pic_30.jpg', 0.0, '07:00', 'carpool', 'Christopher Abuan', '158-C', 'Magtanggol St.', '158-C Magtanggol St. Bgy. 29 Maypajo, Caloocan City', 'Maypajo', 'Barangay 29', 'City of Caloocan', 'NCR, Third District', 1410, 'DM', 'MHAH', '1', '2022-07-27', 'Erwin Tan', 1, 1, 3, 0, 0),
(8, 34, 'CORPUZ_Antonio', 'Corpuz', 'Antonio', 'Tony', 'bosstony', 'ADM', '', 'DR2', '1965-12-14', 'M', 'Married', '1997-02-01', '', 'pic_34.jpg', 0.0, '06:00', 'ownCar', '', '', '8248', 'Camachile', '', 'San Antonio', 'City of Makati', 'NCR, Fourth District', 1203, 'DR2', 'ADM', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(9, 37, 'LLANES_Ferdinand', 'Llanes', 'Ferdinand', 'Ferdie', 'llanes', 'BOI', 'BOI', 'DM', '1969-10-31', 'M', 'Married', '1997-08-15', 'llanes-kdt/P/KHI', 'pic_37.jpg', 2.0, '06:00', 'carpool', 'Al Shariff Gallardo', '', 'Blk 8 lot 27', '', 'Veracruz', 'Malitlit', 'City of Santa Rosa', 'Laguna', 2406, 'DM', 'BOI', '1', '2022-03-31', '', 1, 1, 3, 0, 0),
(10, 40, 'CABELLO_Aristeo', 'Cabello', 'Aristeo', 'Aris', 'aris', 'ENV', 'CHE/ENV', 'AM', '1976-01-24', 'M', 'Married', '1997-10-16', 'cabello-kdt/P/KHI', 'pic_40.jpg', 1.0, '06:00', 'carpool', 'Aristeo Cabello', '', 'Lot 34', '18 Ohio Street', 'Camella Homes', 'Salinas IV', 'City of Bacoor', 'Cavite', 4102, 'AM', 'ENV', '1', '2022-03-31', '', 1, 1, 3, 0, 0),
(11, 43, 'AMPIG_Rommel', 'Ampig', 'Rommel', 'Rommel', 'rommel1', 'MIL', 'MIL/CEM/INT/MPM/ETCL', 'DM', '1972-01-15', 'M', 'Married', '1998-01-15', 'ampig-kdt/P/KHI', 'pic_43.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'DM', 'MIL', '0', '2022-04-19', 'Ernesto Veloso', 0, 1, 3, 0, 0),
(12, 55, 'PEREZ_April', 'Perez', 'April', 'April', 'april', 'ACT', '', 'SA', '1976-04-09', 'F', 'Single', '1998-03-23', 'perez-kdt/P/KHI', 'pic_55.jpg', 0.0, '06:00', 'carpool', 'Lorenzo Diaz', 'Missouri ', '418', 'Dr Sixto Avenue', 'Riverfront Residences', 'Caniogan', 'City of Pasig', 'NCR, Second District', 1606, 'SA', 'ACT', '1', '2022-03-31', '', 1, 1, 0, 0, 0),
(13, 61, 'BALISBIS JR._Cezar', 'Balisbis Jr.', 'Cezar', 'Czar', 'czar', 'ANA', 'ANA/SHI/SYS/IT', 'AM', '1974-09-18', 'M', 'Married', '1998-04-16', 'balisbis-kdt/P/KHI', 'pic_61.jpg', 0.0, '06:30', 'publicTransportation', '', 'Unit 4A', '#4', 'Haig Street', '_', 'Daang Bakal', 'City of Mandaluyong', 'NCR, Second District', 0, 'AM', 'ANA', '1', '2022-03-31', '', 1, 1, 3, 0, 0),
(14, 101, 'SORIANO_Sharon Ann', 'Soriano', 'Sharon Ann', 'Ann', 'anne', 'ADM', '', 'ASS', '1976-12-12', 'F', 'Married', '2007-03-03', 'soriano-kdt/P/KHI', 'pic_101.jpg', 0.0, '06:00', 'Arnold', '05:10/15:08', '', 'B2 L11', 'Kiwi St.,', 'Greenlane Villas ', 'Bayanan', 'City of Bacoor', 'Cavite', 4102, 'ASS', 'ADM', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(15, 104, 'VELOSO_Ernesto', 'Veloso', 'Ernesto', 'Lou', 'LOU', 'MNG', 'MNG/ENV/BOI', 'SM', '1967-03-24', 'M', 'Married', '2000-07-03', 'veloso-kdt/P/KHI', 'pic_104.jpg', 9.0, '06:30', 'ownCar', '', '', '#15', 'Road 10-B', 'UPS V', 'San Isidro', 'City of Parañaque', 'NCR, Fourth District', 1713, 'SM', 'MNG', '1', '2022-03-31', '', 1, 1, 4, 1, 0),
(16, 107, 'DIAZ_Lorenzo', 'Diaz', 'Lorenzo', 'Lorenz', 'etuc', 'CEM', 'CEM/ETCL/MPM/INT', 'AM', '1974-11-06', 'M', 'Married', '2000-10-16', 'diaz-kdt/P/KHI', 'pic_107.jpg', 2.0, '06:00', 'carpool', 'Lorenzo Diaz', '214 Riverfront Res.', '', 'Dr. Sixto Avenue', '', 'Caniogan', 'City of Pasig', 'NCR, Second District', 1606, 'AM', 'CEM', '1', '2022-03-31', '', 1, 1, 3, 0, 0),
(17, 117, 'VITALICIO_Mae Anne', 'Vitalicio', 'Mae Anne', 'Mae', 'mae', 'ENV', 'ENV', 'AM', '1976-11-28', 'F', 'Single', '2002-07-01', 'vitalicio-kdt/P/KHI', 'pic_117.jpg', 2.5, '06:00', 'carpool', 'Lorenzo Diaz', '', '47B', '', 'Countryside', 'Barangka Ibaba', 'City of Mandaluyong', 'NCR, Second District', 1550, 'AM', 'ENV', '1', '2022-03-31', '', 1, 1, 3, 0, 0),
(18, 121, 'DERIGAY_Arlene', 'Derigay', 'Arlene', 'Arlene', 'arlene', 'ADM', '', 'AAR', '1977-11-20', 'F', 'Married', '2002-01-02', 'magno-kdt/P/KHI', 'pic_121.jpg', 0.0, '07:00', 'ownCar', '', '', '', '', '', 'Bayanan', 'City of Bacoor', 'Cavite', 4102, 'AAR', 'ADM', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(19, 122, 'FABIA_Roderick', 'Fabia', 'Roderick', 'Rick', 'kuyarick', 'ADM', '', 'DR', '1970-03-08', 'M', 'Married', '2004-08-18', '', 'pic_122.jpg', 0.0, '06:00', 'bicycle', '', '', 'Blk 9, Lot 1', '', 'GPL3', 'Anabu II-B', 'City of Imus', 'Cavite', 4103, 'DR', 'ADM', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(20, 134, 'BECINA_Artemio Roel', 'Becina', 'Artemio Roel', 'Brix', 'brix', 'EE', 'EE', 'AM', '1978-04-10', 'M', 'Married', '2002-09-02', 'becina-kdt/P/KHI', 'pic_134.jpg', 1.5, '06:30', 'ownCar', '', '', '385', 'tatang exequiel compound', '', 'talon uno', 'City of Las Piñas', 'NCR, Fourth District', 1707, 'AM', 'EE', '1', '2022-03-31', '', 1, 1, 4, 1, 0),
(21, 145, 'BARADAS_Ryan', 'Baradas', 'Ryan', 'Ryan', 'ryan', 'CRY', '', 'SSV', '1981-03-25', 'M', 'Married', '2005-04-18', 'baradas-kdt/P/KHI', 'pic_145.jpg', 1.5, '07:00', 'ownCar', '', 'E.T. Homes 1', 'A-13', 'Naga Road', '', 'Pulang Lupa Dos', 'City of Las Piñas', 'NCR, Fourth District', 1740, 'SSV', 'CRY', '1', '2022-03-31', '', 1, 1, 0, 0, 0),
(22, 158, 'VALDEZ_Ramir', 'Valdez', 'Ramir', 'Ramir', 'ramir', 'EE', 'EE', 'DM', '1965-11-25', 'M', 'Married', '2006-04-03', 'valdez-kdt/P/KHI', 'pic_158.jpg', 14.1, '06:00', 'ownCar', '', '', 'Block 1 Lot 12', '', 'Amaia Scapes General Trias', 'Santiago', 'City of General Trias', 'Cavite', 4107, 'DM', 'EE', '1', '2022-03-31', '', 1, 1, 3, 0, 0),
(23, 172, 'VIRAY_Jermaine', 'Viray', 'Jermaine', 'Maine', 'maine', 'MHAH', '', 'SSV', '1982-09-20', 'F', 'Married', '2006-05-15', 'marasigan-kdt/P/KHI', 'pic_172.jpg', 0.5, '06:00', 'carpool', 'Aristeo Cabello', 'N/A', 'Blk 19 Lot 4', 'Iligan Street', 'Southern City ', 'Tanzang Luma IV', 'City of Imus', 'Cavite', 4103, 'SSV', 'MHAH', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(24, 173, 'AGUILAR_John Isaac', 'Aguilar', 'John Isaac', 'Ice', 'ice', 'EE', '', 'SSV', '1983-12-24', 'M', 'Married', '2006-05-22', 'aguilar-kdt/P/KHI', 'pic_173.jpg', 0.3, '07:00', 'ownCar', '', '', 'L5, B4', 'Essen St.', 'Mercedes Exec. Vill.', 'San Miguel', 'City of Pasig', 'NCR, Second District', 1600, 'SSV', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(25, 174, 'APOSTOL_Roel Boy', 'Apostol', 'Roel Boy', 'Putol', 'roel', 'EE', '', 'SSV', '1983-06-20', 'M', 'Married', '2006-08-22', 'apostol-kdt/P/KHI', 'pic_174.jpg', 0.0, '06:10', 'carpool', 'Roel Boy Apostol', '', '', '', '', 'San Joaquin', 'City of Pasig', 'NCR, Second District', 1601, 'SSV', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(26, 185, 'DE JESUS_Ryan', 'De Jesus', 'Ryan', 'Ryan', 'ryanm', 'PIP', '', 'SSV', '1982-08-25', 'M', 'Married', '2006-11-16', 'dejesus-kdt/P/KHI', 'pic_185.jpg', 0.0, '06:00', 'carpool', 'Evangeline Panado', '', '8259', 'Camachile Street', 'San Antonio Village', 'San Antonio', 'City of Makati', 'NCR, Fourth District', 1203, 'SSV', 'PIP', '1', '2022-03-31', '', 1, 1, 0, 0, 0),
(27, 194, 'CASTUERA_Maxwell', 'Castuera', 'Maxwell', 'Max', 'max', 'MHAH', '', 'SSV', '1980-03-07', 'M', 'Single', '2007-01-02', 'castuera-kdt/P/KHI', 'pic_194.jpg', 0.0, '07:00', 'ownCar', '', '', '4002', 'Gen. Malvar', '', 'Bangkal', 'City of Makati', 'NCR, Fourth District', 1233, 'SSV', 'MHAH', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(28, 209, 'LEAL JR._Ernesto', 'Leal Jr.', 'Ernesto', 'Leal', 'ernesto', 'CEM', 'CEM/ETCL/MPM', 'SSV', '1982-09-28', 'M', 'Married', '2007-03-01', 'leal-kdt/P/KHI', 'pic_209.jpg', 0.5, '07:30', 'motorCycle', '', '', 'Lot5 Blk.1', '', 'Westwood 4', 'Pasong Camachile II', 'City of General Trias', 'Cavite', 4107, 'SSV', 'CEM', '1', '2022-03-31', '', 1, 1, 0, 0, 0),
(29, 212, 'LAZARO_Edmon', 'Lazaro', 'Edmon', 'Mon', 'edmon', 'SYS', 'SHI/SYS', 'SSS', '1984-10-20', 'M', 'Married', '2007-03-21', 'lazaro-kdt/P/KHI', 'pic_212.jpg', 0.0, '06:15', 'carpool', 'Rustum Oliver Caunga', '50', '50', 'Virginia Street', ',Manotoc Subdivision', 'Santo Niño', 'City of Marikina', 'NCR, Second District', 1800, 'SSS', 'SYS', '1', '2022-03-31', '', 1, 1, 4, 1, 1),
(30, 215, 'PALMONES_Michael', 'Palmones', 'Michael', 'Mike', 'michaelp', 'CEM', '', 'SSV', '1979-12-12', 'M', 'Single', '2007-03-21', 'palmones-kdt/P/KHI', 'pic_215.jpg', 4.0, '07:00', 'carpool', 'Joseph Michael Macalalad', '', 'B12 L10', 'Lontoc', 'PVHAI', 'Calzada', 'City of Taguig', 'NCR, Fourth District', 1635, 'SSV', 'CEM', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(31, 221, 'CAMATO JR._Gerardo', 'Camato Jr.', 'Gerardo', 'Gerald', 'gerard', 'ENV', '', 'SSV', '1984-10-14', 'M', 'Married', '2007-05-16', 'camato-kdt/P/KHI', 'pic_221.jpg', 0.0, '08:00', 'publicTransportation', '', '', '15Th', 'Cristo rey', 'SAV3', 'San Antonio', 'City of Parañaque', 'NCR, Fourth District', 1715, 'SSV', 'ENV', '1', '2022-03-31', '', 1, 1, 0, 0, 0),
(32, 222, 'BELTRAN_Jeffrey', 'Beltran', 'Jeffrey', 'Jeff', 'jeffrey', 'MIL', '', 'SSV', '1983-12-30', 'M', 'Single', '2007-05-16', 'beltran-kdt/P/KHI', 'pic_222.jpg', 0.0, '07:00', 'ownCar', '', '', '1', 'Palo Maria', '', 'Western Bicutan', 'City of Taguig', 'NCR, Fourth District', 1630, 'SSV', 'MIL', '1', '2022-03-31', '', 1, 1, 0, 0, 0),
(33, 223, 'PAHEL_Jobert', 'Pahel', 'Jobert', 'Jobs', 'jobert', 'MIL', '', 'SSV', '1982-08-21', 'M', 'Married', '2007-05-16', 'pahel-kdt/P/KHI', 'pic_223.jpg', 0.0, '07:00', 'publicTransportation', '', '', '142 BLK2', 'LANDSCAPE AREA', 'UPS4', 'Marcelo Green Village', 'City of Parañaque', 'NCR, Fourth District', 1700, 'SSV', 'MIL', '1', '2022-03-31', '', 1, 1, 0, 0, 0),
(34, 224, 'DESOLOC_Blessel', 'Desoloc', 'Blessel', 'Bles', 'bles', 'ENV', '', 'SSV', '1985-03-29', 'F', 'Single', '2007-05-16', 'desoloc-kdt/P/KHI', 'pic_224.jpg', 0.0, '08:00', 'publicTransportation', '', '-', 'Block 22 Lot 24', '', 'Green Estate 2', 'Malagasang 1-F', 'City of Cavite', 'Cavite', 4103, 'SSV', 'ENV', '1', '2022-03-31', '', 1, 1, 0, 0, 0),
(35, 226, 'GULAPA_Francis Martee', 'Gulapa', 'Francis Martee', 'Martee', 'martee', 'EE', '', 'SSV', '1985-01-23', 'M', 'Married', '2007-05-16', 'gulapa-kdt/P/KHI', 'pic_226.jpg', 0.0, '06:00', 'carpool', 'Francis Martee Gulapa', '', '17A', 'Peugeot Street', 'Village East Executive Homes ', 'Santo Domingo', 'Cainta', 'Rizal', 1900, 'SSV', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(36, 230, 'OLIVEROS_Mark Anthony', 'Oliveros', 'Mark Anthony', 'Mark', 'mark', 'MHAH', '', 'SV', '1983-04-16', 'M', 'Married', '2007-06-25', 'oliveros-kdt/P/KHI', 'pic_230.jpg', 0.5, '07:00', 'carpool', 'Mark Anthony Oliveros', '', 'Blk 4, Lot 8', 'Peach', 'Park Infina', 'Alapan II-A', 'City of Imus', 'Cavite', 4103, 'SV', 'MHAH', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(37, 238, 'SESE_Joseph Ferdinand', 'Sese', 'Joseph Ferdinand', 'Joseph', 'sese', 'ENV', '', 'SV', '1973-09-11', 'M', 'Married', '2007-08-16', 'sese-kdt/P/KHI', 'pic_238.jpg', 8.0, '08:00', 'motorCycle', '', '', '', '', '', 'Cupang', 'Arayat', 'Pampanga', 2012, 'SV', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(38, 240, 'MIRANDA_Christian Jay', 'Miranda', 'Christian Jay', 'Chris', 'christian', 'CEM', '', 'SV', '1983-08-25', 'M', 'Married', '2007-08-16', 'miranda-kdt/P/KHI', 'pic_240.jpg', 0.0, '07:00', 'carpool', 'Mark Anthony Oliveros', 'LANCASTER NEW CITY', 'BLOCK 9 LOT 10', 'KIPLING', 'BRIGHTON 6', 'Santa Clara', 'City of General Trias', 'Cavite', 4107, 'SV', 'CEM', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(39, 243, 'RAMOS_Sheena', 'Ramos', 'Sheena', 'Shin', 'sheena', 'ACT', '', 'SAA', '1985-09-03', 'F', 'Married', '2007-12-03', 'serdina-kdt/P/KHI', 'pic_243.jpg', 0.0, '06:00', 'Arnold', '04:20/15:00', '', 'Blk 1A Lot 11', 'Lessandra', 'Camella', 'Bagtas', 'Tanza', 'Cavite', 4108, 'SAA', 'ACT', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(40, 252, 'ARANETA_Rex', 'Araneta', 'Rex', 'Rex', 'rex-al', 'CIV', '', 'SSV', '1983-05-16', 'M', 'Married', '2008-05-19', 'araneta-kdt/P/KHI', 'pic_252.jpg', 0.5, '06:30', 'carpool', 'Al Shariff Gallardo', '', 'Blk 14 Lot 22', 'Chico', 'South Fairway Homes', 'Landayan', 'City of San Pedro', 'Laguna', 4023, 'SSV', 'CIV', '1', '2022-03-31', '', 1, 1, 3, 0, 0),
(41, 256, 'SAHAGUN_Michelle', 'Sahagun', 'Michelle', 'Cheng', 'cheng', 'CEM', 'INT/CEM', 'SV', '1982-05-20', 'F', 'Married', '2010-03-01', 'canalda-kdt/P/KHI', 'pic_256.jpg', 2.0, '06:00', 'carpool', 'Roel Boy Apostol', '', '34-C', 'BANAAG ST', '', 'Pineda', 'City of Pasig', 'NCR, Second District', 1603, 'SV', 'CEM', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(42, 257, 'ONOD_Abeel', 'Onod', 'Abeel', 'Abel', 'abel', 'MIL', '', 'SV', '1986-07-07', 'M', 'Married', '2010-03-01', 'onod-kdt/P/KHI', 'pic_257.jpg', 0.0, '06:00', 'ownCar', '', '', '107-D', '7th Avenue', '', 'East Rembo', 'City of Makati', 'NCR, Fourth District', 1216, 'SV', 'MIL', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(43, 259, 'LUCENA_Rey', 'Lucena', 'Rey', 'Rey', 'rey', 'CEM', '', 'SV', '1987-05-04', 'M', 'Married', '2010-03-01', 'lucena-kdt/P/KHI', 'pic_259.jpg', 0.0, '07:00', 'ownCar', '', '', '478B', 'Miguelin St', '', 'Barangay 455', 'Sampaloc, City of Manila', 'NCR, First District', 1008, 'SV', 'CEM', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(44, 260, 'VERANO_Ronald', 'Verano', 'Ronald', 'RV', 'rv', 'ETCL', '', 'SV', '1984-07-11', 'M', 'Married', '2010-03-01', 'verano-kdt/P/KHI', 'pic_260.jpg', 1.5, '07:00', 'bicycle', '', '310-A', '', 'eusebio', '', 'Barangay 42', 'Pasay City', 'NCR, Fourth District', 1306, 'SV', 'ETCL', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(45, 261, 'VILLAMOR_Amor', 'Villamor', 'Amor', 'Amor', 'amor', 'CHE', '', 'SV', '1984-09-15', 'M', 'Married', '2010-03-01', 'villamor-kdt/P/KHI', 'pic_261.jpg', 0.1, '06:00', 'Tony', '05:00/15:00', 'C3-1H', 'California Garden Square', 'Libertad Street', '', 'Highway Hills', 'City of Mandaluyong', 'NCR, Second District', 1550, 'SV', 'CHE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(46, 262, 'CANTARA_Mark Joel', 'Cantara', 'Mark Joel', 'Joel', 'cantara', 'MHAH', '', 'SV', '1984-01-20', 'M', 'Single', '2010-03-01', 'cantara-kdt/P/KHI', 'pic_262.jpg', 0.0, '06:00', 'publicTransportation', '', '', '65', 'Premium', 'GSIS Village, Project 8', 'Sangandaan', 'Quezon City', 'NCR, Second District', 1106, 'SV', 'MHAH', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(47, 263, 'PASCUA_Henry', 'Pascua', 'Henry', 'Henry', 'henry', 'MHAH', '', 'SV', '1984-06-19', 'M', 'Married', '2010-03-01', 'pascua-kdt/P/KHI', 'pic_263.jpg', 0.5, '07:00', 'motorCycle', '', '', 'B8 L6', 'Williamburg', 'Chesapeake Village', 'Buhay na Tubig', 'City of Imus', 'Cavite', 4103, 'SV', 'MHAH', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(48, 264, 'CULAR_Giulian Louis', 'Cular', 'Giulian Louis', 'Louis', 'louis', 'CRY', '', 'SDE', '1986-06-21', 'M', 'Single', '2010-03-01', 'cular-kdt/P/KHI', 'pic_264.jpg', 2.2, '06:30', 'carpool', 'Al Shariff Gallardo', '', 'B-41 L-5', 'Bentley Avenue', 'South Spring', 'Canlalay', 'City of Biñan', 'Laguna', 4024, 'SDE', 'CRY', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(49, 265, 'ONOD_Amalia', 'Onod', 'Amalia', 'Amie', 'amie', 'ENV', '', 'SDE', '1989-07-05', 'F', 'Married', '2010-03-01', 'nodalo-kdt/P/KHI', 'pic_265.jpg', 0.0, '06:00', 'ownCar', '', '', '107-D', '7th Avenue', '', 'East Rembo', 'City of Makati', 'NCR, Fourth District', 1216, 'SDE', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(50, 268, 'SANDOVAL_Dan Christian', 'Sandoval', 'Dan Christian', 'Dan', 'sandoval', 'PIP', '', 'SV', '1985-10-06', 'M', 'Single', '2010-06-01', 'sandoval-kdt/P/KHI', 'pic_268.jpg', 0.0, '06:00', 'Tony', '05:30/17:00', '4007', 'SM LIGHT RESIDENCES', 'MADISON', '', 'Barangka Ilaya', 'City of Mandaluyong', 'NCR, Second District', 1550, 'SV', 'PIP', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(51, 270, 'CARINGAL_Gian Carlo', 'Caringal', 'Gian Carlo', 'Carlo', 'carlo', 'PIP', '', 'SV', '1985-12-15', 'M', 'Married', '2010-06-01', 'caringal-kdt/P/KHI', 'pic_270.jpg', 2.3, '06:00', 'ownCar', '', '', '21', 'Castello Street', 'Casa Milan Neopolitan', 'Greater Lagro', 'Quezon City', 'NCR, Second District', 1100, 'SV', 'PIP', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(52, 272, 'CAVEIRO_Vincent', 'Caveiro', 'Vincent', 'Vince', 'vince', 'PIP', '', 'SV', '1986-01-02', 'M', 'Married', '2010-06-01', 'caveiro-kdt/P/KHI', 'pic_272.jpg', 0.0, '08:00', 'publicTransportation', '', 'D&D Place', '38', 'Clemente Jose', 'Malibay', 'Barangay 159', 'Pasay City', 'NCR, Fourth District', 1300, 'SV', 'PIP', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(53, 279, 'PANOPIO_Luisito', 'Panopio', 'Luisito', 'Louie', 'lpanopio', 'MHAH', '', 'SV', '1984-02-27', 'M', 'Single', '2010-06-16', 'panopio-kdt/P/KHI', 'pic_279.jpg', 2.5, '06:00', 'publicTransportation', '', '', '5', 'Baluarte Street', 'Camella Homes 4', 'Poblacion', 'City of Muntinlupa', 'NCR, Fourth District', 1776, 'SV', 'MHAH', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(54, 281, 'CURA_Leonard Ryan', 'Cura', 'Leonard Ryan', 'Ryan', 'cura', 'CHE', '', 'SV', '1986-12-08', 'M', 'Married', '2010-06-16', 'cura-kdt/P/KHI', 'pic_281.jpg', 0.2, '06:30', 'publicTransportation', '', '', 'BLK 2 Lot 14', 'Sampaguita St.', 'The Grove', 'Gatbuca', 'Calumpit', 'Bulacan', 3003, 'SV', 'CHE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(55, 283, 'CENIZAL_Ma. Evangeline', 'Cenizal', 'Ma. Evangeline', 'Vangie', 'adami', 'EE', '', 'SV', '1986-10-22', 'F', 'Married', '2010-06-16', 'adami-kdt/P/KHI', 'pic_283.jpg', 0.0, '06:00', 'Arnold', '04:45/15:00', '', 'BLK 6 - LOT 12', 'ROGER FEDERER', 'SOUTH DASMA GARDEN VILLAS', 'Salawag', 'City of Dasmariñas', 'Cavite', 4114, 'SV', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(56, 284, 'CIDRO_James Eric', 'Cidro', 'James Eric', 'Jim', 'james', 'EE', '', 'SV', '1987-10-18', 'M', 'Married', '2010-06-16', 'cidro-kdt/P/KHI', 'pic_284.jpg', 0.0, '06:00', 'publicTransportation', '', '9E', '-', '5th Avenue', '-', 'Socorro', 'Quezon City', 'NCR, Second District', 1109, 'SV', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(57, 288, 'GODOY_JHON RAY', 'Godoy', 'Jhon Ray', 'Jhon', 'jhon', 'EE', '', 'SV', '1989-01-10', 'M', 'Married', '2011-01-03', 'godoy-kdt/P/KHI', 'pic_288.jpg', 0.0, '07:00', 'publicTransportation', '', '', '#30', 'Calle Cabasaan', '', 'South Signal Village', 'City of Taguig', 'NCR, Fourth District', 1632, 'SV', 'EE', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(58, 290, 'ARIAP_JOMANIL', 'Ariap', 'Jomanil', 'Joma', 'joma', 'CRY', '', 'SDE', '1988-06-27', 'M', 'Single', '2011-01-03', 'ariap-kdt/P/KHI', 'pic_290.jpg', 0.0, '06:50', 'bicycle', '', '', 'Unit 310-A', 'Eusebio St.', 'Tramo', 'Barangay 42', 'Pasay City', 'NCR, Fourth District', 1300, 'SDE', 'CRY', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(59, 291, 'LLOSALA_ROWEL', 'Llosala', 'Rowel', 'Wel', 'rowel', 'CHE', '', 'SV', '1988-02-26', 'M', 'Married', '2011-01-03', 'llosala-kdt/P/KHI', 'pic_291.jpg', 0.0, '06:00', 'carpool', 'Jasper Dimaapi', 'Legian 2 Phase B', 'Block 3 Lot 26', '4th street', 'Legian 2', 'Carsadang Bago I', 'City of Imus', 'Cavite', 4103, 'SV', 'CHE', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(60, 293, 'DIMAAPI_JASPER', 'Dimaapi', 'Jasper', 'Jasper', 'jasper', 'ETCL', '', 'SV', '1989-05-16', 'M', 'Single', '2011-01-03', 'dimaapi-kdt/P/KHI', 'pic_293.jpg', 0.0, '06:00', 'carpool', 'Jasper Dimaapi', '', 'Blk 5 Lot 5', 'Matulungin St', 'Bayanihan Homes', 'Anabu II-D', 'City of Imus', 'Cavite', 4103, 'SV', 'ETCL', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(61, 295, 'MORENO_Rex', 'Moreno', 'Rex', 'Rex', 'moreno', 'MHAH', 'MHAH', 'AM', '1981-03-27', 'M', 'Single', '2011-05-02', 'moreno-kdt/P/KHI', 'pic_295.jpg', 7.0, '07:30', 'publicTransportation', '', 'N/A', '2697', 'General Cailles', 'N/A', 'Bangkal', 'City of Makati', 'NCR, Fourth District', 1233, 'AM', 'MHAH', '1', '2022-03-31', '', 1, 1, 3, 0, 0),
(62, 296, 'MACALALAD_Joseph Michael', 'Macalalad', 'Joseph Michael', 'Joseph', 'macalalad', 'ENV', 'ENV', 'AM', '1981-02-16', 'M', 'Married', '2011-05-02', 'macalalad-kdt/P/KHI', 'pic_296.jpg', 7.4, '07:15', 'carpool', 'Joseph Michael Macalalad', '304 Spruce bldg. Maple Place', '', 'Molave lane', 'Acacia Estates', 'Ususan', 'City of Taguig', 'NCR, Fourth District', 1632, 'AM', 'ENV', '1', '2022-03-31', '', 1, 1, 3, 0, 0),
(63, 299, 'CANO_Bryan Jay', 'Cano', 'Bryan Jay', 'Bryan', 'bryan', 'BOI', 'BOI/INT', 'SV', '1988-08-12', 'M', 'Single', '2011-08-01', 'cano-kdt/P/KHI', 'pic_299.jpg', 0.7, '06:00', 'motorCycle', '', 'Tower 3 14E', 'San Lorenzo Place Condominium', 'EDSA cor Don Chino Roces Ave', '', 'Bangkal', 'City of Makati', 'NCR, Fourth District', 1233, 'SV', 'BOI', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(64, 301, 'LINA_Dominador Joshua', 'Lina', 'Dominador Joshua', 'Josh', 'joshua', 'BOI', 'BOI/CEM', 'SDE', '1989-07-03', 'M', 'Single', '2011-08-01', 'lina-kdt/P/KHI', 'pic_301.jpg', 0.5, '08:30', 'ownCar', '', '', '105', 'Alligator St Commando Rd', '', 'Rizal', 'City of Makati', 'NCR, Fourth District', 1208, 'SDE', 'BOI', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(65, 302, 'SAMPAGA_LOUIE', 'Sampaga', 'Louie', 'Louie', 'sampaga', 'EE', '', 'SDE', '1987-12-02', 'M', 'Married', '2012-01-16', 'sampaga-kdt/P/KHI', 'pic_302.jpg', 0.0, '07:00', 'publicTransportation', '', '', 'Lot 25 Block 6A', 'Amethys', 'Jewel Homes', 'Buenavista III', 'City of General Trias', 'Cavite', 4107, 'SDE', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(66, 304, 'MUNDO_DAISY', 'Mundo', 'Daisy', 'Daisy', 'daisy', 'ENV', 'ENV/CHE', 'DE3', '1979-01-18', 'F', 'Single', '2012-01-16', 'mundo-kdt/P/KHI', 'pic_304.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'DE3', 'ENV', '0', '2022-03-31', '', 0, 0, 0, 0, 0),
(67, 305, 'ESCUETA_RODERICK', 'Escueta', 'Roderick', 'Eric', 'roderick', 'PIP', '', 'SDE', '1981-02-09', 'M', 'Married', '2012-01-16', 'escueta-kdt/P/KHI', 'pic_305.jpg', 0.0, '06:15', 'carpool', 'Jomari Sanao', '', 'Blk 5 lot 61', '', 'Vista Rosa', 'Soro-soro', 'City of Biñan', 'Laguna', 4024, 'SDE', 'PIP', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(68, 306, 'BELEN_KERVIN', 'Belen', 'Kervin', 'Kervin', 'kervin', 'PIP', '', 'SDE', '1988-07-23', 'M', 'Married', '2012-01-16', 'belen-kdt/P/KHI', 'pic_306.jpg', 0.0, '06:20', 'motorCycle', '', '', '5 / Blk 41', 'chrysanthenum', '', 'Addition Hills', 'City of Mandaluyong', 'NCR, Second District', 1550, 'SDE', 'PIP', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(69, 307, 'BALLON_VERONICA', 'Ballon', 'Veronica', 'Vec', 'vec', 'IT', '', 'IT-SV', '1989-12-10', 'F', 'Married', '2012-05-07', 'mendoza-kdt/P/KHI', 'pic_307.jpg', 0.0, '06:30', 'ownCar', '', '', 'B10, L117', 'Sandpiper St.', 'Westwood 1, Lancaster', 'Pasong Camachile II', 'City of General Trias', 'Cavite', 4107, 'IT-SV', 'IT', '1', '2022-03-31', '', 1, 1, 4, 1, 1),
(70, 310, 'TUMAOB_FERDINAND', 'Tumaob', 'Ferdinand', 'Tommy', 'tommy', 'MIL', '', 'SDE', '1984-12-18', 'M', 'Married', '2012-05-16', 'tumaob-kdt/P/KHI', 'pic_310.jpg', 4.0, '06:30', 'motorCycle', '', '', '', '', 'Gumamela 2 Phase 4', 'Cupang', 'City of Antipolo', 'Rizal', 1870, 'SDE', 'MIL', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(71, 311, 'PENETRANTE JR._JORGE', 'Penetrante Jr.', 'Jorge', 'JR', 'jorge', 'BOI', '', 'SV', '1986-10-28', 'M', 'Single', '2012-05-16', 'penetrante-kdt/P/KHI', 'pic_311.jpg', 2.0, '08:00', 'publicTransportation', '', '28Q Pioneer Woodlands Tower 5', '', 'Pioneer St., cor. EDSA', '', 'Barangka Ilaya', 'City of Mandaluyong', 'NCR, Second District', 1550, 'SV', 'BOI', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(72, 312, 'LUCAS_ADELBERT', 'Lucas', 'Adelbert', 'Adel', 'adel', 'BOI', '', 'SDE', '1988-08-18', 'M', 'Single', '2012-05-16', 'lucas-kdt/P/KHI', 'pic_312.jpg', 0.0, '08:00', 'publicTransportation', '', '', '934', 'Remedios', '', 'Barangay 691', 'Malate, City of Manila', 'NCR, First District', 1004, 'SDE', 'BOI', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(73, 313, 'AGUSTINES_ALBERT', 'Agustines', 'Albert', 'Albert', 'albert', 'EE', '', 'SDE', '1987-07-24', 'M', 'Single', '2012-05-16', 'agustines-kdt/P/KHI', 'pic_313.jpg', 0.0, '07:00', 'publicTransportation', '', '', '7', 'erlnda drv.', 'vermont  royale', 'Mayamot', 'City of Antipolo', 'Rizal', 1870, 'SDE', 'EE', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(74, 314, 'SANGALANG_DICKENSON', 'Sangalang', 'Dickenson', 'Dick', 'dickenson', 'EE', '', 'SDE', '1983-11-17', 'M', 'Married', '2012-05-16', 'sangalang_d-kdt/P/KHI', 'pic_314.jpg', 6.7, '06:20', 'ownCar', '', '', 'PH4 B4 L13', 'SANGGIL', 'SPRINGVILLE HEIGHTS', 'Molino VII', 'City of Bacoor', 'Cavite', 4102, 'SDE', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(75, 316, 'BAUTISTA JR._CELSO', 'Bautista Jr.', 'Celso', 'Ceejay', 'cj', 'CEM', '', 'SDE', '1991-05-23', 'M', 'Single', '2013-02-16', 'bautista-kdt/P/KHI', 'pic_316.jpg', 0.0, '06:00', 'motorCycle', '', 'N/A', '1565E', 'Valentina', 'N/A', 'Barangay 814', 'Paco, City of Manila', 'NCR, First District', 1007, 'DE3', 'CEM', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(76, 320, 'ESCUETA JR._JUANITO', 'Escueta Jr.', 'Juanito', 'Jeck', 'jeckzay', 'EE', '', 'DE3', '1984-03-23', 'M', 'Married', '2013-02-16', 'escueta_j-kdt/P/KHI', 'pic_320.jpg', 1.6, '06:00', 'carpool', 'Al Shariff Gallardo', '', '1376', 'Macopa St.', 'Garcia Subdivision San Antonio', 'Biñan', 'City of Biñan', 'Laguna', 4024, 'DE3', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(77, 321, 'BIGTAS_KEITH CHARM', 'Bigtas', 'Keith Charm', 'Charm', 'charm', 'EE', '', 'DE3', '1985-03-26', 'F', 'Single', '2013-02-16', 'bigtas-kdt/P/KHI', 'pic_321.jpg', 2.2, '07:00', 'carpool', 'Marie Eleonor Bio', '', '48', 'MRT Avenue', '', 'New Lower Bicutan', 'City of Taguig', 'NCR, Fourth District', 1630, 'DE3', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(78, 322, 'DELA ROSA_ESTER', 'Dela Rosa', 'Ester', 'Tets', 'ester', 'EE', '', 'SDE', '1987-02-28', 'F', 'Single', '2013-02-16', 'delarosa-kdt/P/KHI', 'pic_322.jpg', 0.0, '06:10', 'carpool', 'Roel Boy Apostol', '', '61C', 'C. JOSE ST.,', '', 'Barangay 160', 'Pasay City', 'NCR, Fourth District', 1300, 'SDE', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(79, 323, 'BORLAGON_ALVIN JAN', 'Borlagon', 'Alvin Jan', 'Vin', 'vhin', 'BOI', '', 'SDE', '1990-01-29', 'M', 'Married', '2013-02-16', 'borlagon-kdt/P/KHI', 'pic_323.jpg', 0.0, '06:10', 'publicTransportation', '', '', 'L-10, BLk 53', '10-29th St.', 'Villamor', 'Barangay 183', 'Pasay City', 'NCR, Fourth District', 1309, 'SDE', 'BOI', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(80, 328, 'CALLEJA_NOMER', 'Calleja', 'Nomer', 'PIPOY', 'nomer', 'BOI', '', 'SDE', '1989-04-11', 'M', 'Married', '2013-05-02', 'calleja-kdt/P/KHI', 'pic_328.jpg', 1.4, '06:00', 'publicTransportation', '', 'N/A', 'Blk 62 Lot.18', 'N/A', 'Birmingham Subd.Phase 3', 'Pulo', 'City of Cabuyao', 'Laguna', 4025, 'SDE', 'BOI', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(81, 329, 'MARQUESES_JEFF EDWARD', 'Marqueses', 'Jeff Edward', 'JEFF', 'je', 'BOI', '', 'SDE', '1988-11-01', 'M', 'Married', '2013-05-02', 'marqueses_j-kdt/P/KHI', 'pic_329.jpg', 2.2, '08:00', 'publicTransportation', '', '', '1710', 'Sandejas', '', 'Barangay 103', 'Pasay City', 'NCR, Fourth District', 1300, 'SDE', 'BOI', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(82, 330, 'OMIZ_GILBERT JASON', 'Omiz', 'Gilbert Jason', 'GILBERT', 'bert', 'PIP', '', 'SDE', '1991-04-03', 'M', 'Single', '2013-08-01', 'omiz-kdt/P/KHI', 'pic_330.jpg', 0.4, '07:00', 'publicTransportation', '', '', '15264', 'St. Francis St.', '', 'Moonwalk', 'City of Parañaque', 'NCR, Fourth District', 1709, 'SDE', 'PIP', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(83, 332, 'DE GUZMAN_CHRISTOPHER', 'De Guzman', 'Christopher', 'CHRIS', 'chrisdegz', 'ENV', '', 'SDE', '1990-09-22', 'M', 'Single', '2013-08-01', 'deguzman-kdt/P/KHI', 'pic_332.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'SDE', 'ENV', '0', '2022-03-31', '', 0, 0, 0, 0, 0),
(84, 333, 'MATAUM_MICHAEL', 'Mataum', 'Michael', 'KEL', 'kel', 'PIP', '', 'SDE', '1989-06-30', 'M', 'Single', '2013-08-01', 'mataum-kdt/P/KHI', 'pic_333.jpg', 0.7, '08:00', 'publicTransportation', '', '4A', '2971', 'Apolinario St', '', 'Bangkal', 'City of Makati', 'NCR, Fourth District', 1233, 'SDE', 'PIP', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(85, 334, 'MIRANDA_JULEMIR', 'Miranda', 'Julemir', 'JUN JUN', 'jhun', 'ENV', '', 'SDE', '1987-08-26', 'M', 'Single', '2013-08-01', 'miranda_j-kdt/P/KHI', 'pic_334.jpg', 2.1, '07:00', 'publicTransportation', '', '043', '043', 'Santol', 'santo nino', 'Santo Niño', 'Quezon City', 'NCR, Second District', 1008, 'SDE', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(86, 335, 'BALLON_AL JOHN', 'Ballon', 'Al John', 'AL JOHN', 'aljohn', 'MHAH', '', 'SDE', '1989-07-09', 'M', 'Married', '2013-08-01', 'ballon-kdt/P/KHI', 'pic_335.jpg', 0.0, '06:30', 'ownCar', '', '', 'B10, L117', 'Sandpiper Street', 'Westwood 1, Lancaster Estates', 'Pasong Camachile II', 'City of General Trias', 'Cavite', 4107, 'SDE', 'MHAH', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(87, 338, 'BULAN JR._ROSBELT', 'Bulan Jr.', 'Rosbelt', 'ROS', 'ross', 'ENV', '', 'SDE', '1990-03-14', 'M', 'Single', '2013-10-01', 'bulan-kdt/P/KHI', 'pic_338.jpg', 0.0, '07:00', 'motorCycle', '', '', '32', 'Galaxy Road', 'Cielito Homes II', 'San Isidro', 'Taytay', 'Rizal', 1920, 'SDE', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(88, 344, 'PATRON_EDILAINE MAROSE', 'Patron', 'Edilaine Marose', 'EM', 'em', 'CHE', '', 'DE3', '1992-01-24', 'F', 'Single', '2014-01-02', 'patron-kdt/P/KHI', 'pic_344.jpg', 0.0, '06:15', 'carpool', 'Jomari Sanao', '', 'B18 L7', '', 'St Joseph Village 2', 'Santo Tomas', 'City of Biñan', 'Laguna', 4024, 'DE3', 'CHE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(89, 345, 'CAUNGA_RUSTUM OLIVER', 'Caunga', 'Rustum Oliver', 'RUSTUM', 'rocaunga', 'CRY', '', 'DE3', '1990-06-29', 'M', 'Single', '2014-01-02', 'caunga-kdt/P/KHI', 'pic_345.jpg', 0.9, '06:00', 'carpool', 'Rustum Oliver Caunga', '', '17', 'Abu Bakr St.', 'Kingsville Executive Village', 'Mayamot', 'City of Antipolo', 'Rizal', 1870, 'DE3', 'CRY', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(90, 346, 'BIO_MARIE ELEONOR', 'Bio', 'Marie Eleonor', 'MARIE', 'yhelle', 'EE', '', 'DE3', '1991-04-15', 'F', 'Married', '2014-01-02', 'mirabel-kdt/P/KHI', 'pic_346.jpg', 1.2, '07:00', 'carpool', 'Marie Eleonor Bio', '', '4', 'Maestrang Pinang', '', 'Ligid-Tipas', 'City of Taguig', 'NCR, Fourth District', 1638, 'DE3', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(91, 348, 'TOBIAS_JEOFFER', 'Tobias', 'Jeoffer', 'JEOFF', 'jltobias', 'ENV', '', 'DE3', '1990-07-24', 'M', 'Single', '2014-04-01', 'tobias-kdt/P/KHI', 'pic_348.jpg', 0.0, '07:00', 'motorCycle', '', '', 'Blk 77 Lot 7', '12-23rd', 'Villamor', 'Barangay 183', 'Pasay City', 'NCR, Fourth District', 1300, 'DE3', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(92, 350, 'CAJES_JOSEPH', 'Cajes', 'Joseph', 'DODONG', 'josephcc', 'CRY', '', 'DE3', '1990-03-22', 'M', 'Married', '2014-04-01', 'cajes-kdt/P/KHI', 'pic_350.jpg', 1.0, '06:45', 'bicycle', '', '', '310A', 'Eusebio', '', 'Barangay 42', 'Pasay City', 'NCR, Fourth District', 1300, 'DE3', 'CRY', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(93, 352, 'DUCAY_JOHN DAVID', 'Ducay', 'John David', 'DAVID', 'johndavid', 'ENV', '', 'DE3', '1989-08-28', 'M', 'Married', '2014-04-01', 'ducay-kdt/P/KHI', 'pic_352.jpg', 0.9, '07:00', 'carpool', 'John David Ducay', 'Crestly Bldg', '2L10', 'Perla Street', '', 'Barangay 8', 'Pasay City', 'NCR, Fourth District', 1300, 'DE3', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(94, 353, 'TORIO_RAFFY', 'Torio', 'Raffy', 'RAFFY', 'raffy', 'SYS', 'SHI/SYS', 'SSE', '1989-02-02', 'M', 'Single', '2014-04-01', 'torio-kdt/P/KHI', 'pic_353.jpg', 1.2, '09:00', 'ownCar', '', '', '1952', 'RADIAL ROAD 10', '', 'Barangay 110', 'Tondo I/II, City of Manila', 'NCR, First District', 1012, 'SSE', 'SYS', '0', '2022-07-27', 'Erwin Tan', 0, 0, 4, 1, 1),
(95, 355, 'DE JESUS_JOMMUEL', 'De Jesus', 'Jommuel', 'JOM', 'jommuel', 'SYS', 'SHI/SYS', 'SE3', '1992-01-29', 'M', 'Single', '2014-04-01', 'dejesus_j-kdt/P/KHI', 'pic_355.jpg', 0.0, '07:00', 'motorCycle', '', '', '3064', 'Don Simeon St.', '', 'Mapulang Lupa', 'City of Valenzuela', 'NCR, Third District', 1448, 'SE3', 'SYS', '1', '2022-07-27', 'Erwin Tan', 1, 0, 4, 0, 1),
(96, 356, 'SUMAYOP_LIAN MARIE', 'Sumayop', 'Lian Marie', 'LIAN', 'lian', 'EE', '', 'DE3', '1991-02-07', 'F', 'Married', '2014-04-01', 'cabradilla-kdt/P/KHI', 'pic_356.jpg', 0.7, '07:00', 'publicTransportation', '', '', 'Blk 3 Lot 4', 'Sampaguita St.', 'Salanap Compound, Sitio Mendez', 'Baesa', 'Quezon City', 'NCR, Second District', 1106, 'DE3', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(97, 357, 'SANAO_JOMARI', 'Sanao', 'Jomari', 'JOM', 'jomari', 'PIP', '', 'DE3', '1992-11-19', 'M', 'Married', '2014-06-02', 'sanao-kdt/P/KHI', 'pic_357.jpg', 0.9, '06:15', 'carpool', 'Jomari Sanao', '', 'B15 L16 P8', 'GS Taad', 'Garden Villas 3', 'Malusak (Pob.)', 'City of Santa Rosa', 'Laguna', 4026, 'DE3', 'PIP', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(98, 358, 'SANAO_ROXANNE MAY', 'Sanao', 'Roxanne May', 'XANXAN', 'xanxane', 'PIP', '', 'DE3', '1991-03-11', 'F', 'Married', '2014-06-02', 'velez-kdt/P/KHI', 'pic_358.jpg', 0.0, '06:15', 'carpool', 'Jomari Sanao', '', 'blk15 lot 16', 'GS Taad Street', 'Garden Villas 3', 'Malusak (Pob.)', 'City of Santa Rosa', 'Laguna', 4026, 'DE3', 'PIP', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(99, 364, 'BITANG_KIM BRIAN', 'Bitang', 'Kim Brian', 'Kim', 'Kimbrian', 'ENV', '', 'DE3', '1992-02-15', 'F', 'Single', '2014-09-01', 'bitang-kdt/P/KHI', 'pic_364.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'DE3', 'ENV', '0', '2022-03-31', '', 0, 0, 0, 0, 0),
(100, 365, 'MAGNAYE_LARA JOY', 'Magnaye', 'Lara Joy', 'LARA', 'lara', 'ENV', '', 'DE3', '1991-09-17', 'F', 'Married', '2014-09-01', 'dimaculangan-kdt/P/KHI', 'pic_365.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'DE3', 'ENV', '0', '2022-03-31', '', 0, 0, 0, 0, 0),
(101, 367, 'MENDOZA_MARCIAL', 'Mendoza', 'Marcial', 'MARCY', 'marci', 'ENV', '', 'DE3', '1990-05-24', 'M', 'Married', '2014-09-01', 'mendoza_m-kdt/P/KHI', 'pic_367.jpg', 0.4, '07:30', 'publicTransportation', '', '173F', '', 'M. Santos', '', 'Barangay 25', 'Pasay City', 'NCR, Fourth District', 1300, 'DE3', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(102, 370, 'NOPRA_CHARIS CANDY', 'Nopra', 'Charis Candy', 'CANDY', 'candy', 'IT', '', 'IT-SE', '1992-04-14', 'F', 'Single', '2014-09-01', 'nopra-kdt/P/KHI', 'pic_370.jpg', 0.0, '06:00', 'Arnold', '04:45/15:00', '', 'B18 L17 ', '', 'Camachile Subd.', 'Pasong Camachile I', 'City of General Trias', 'Cavite', 4107, 'IT-E3', 'IT', '1', '2022-03-31', '', 1, 0, 4, 0, 1),
(103, 371, 'CORDOVA_YSABEL', 'Cordova', 'Ysabel', 'Ysay', 'ysay', 'MHAH', '', 'DE3', '1991-01-19', 'F', 'Single', '2015-02-02', 'cordova-kdt/P/KHI', 'pic_371.jpg', 0.0, '07:30', 'publicTransportation', '', '2607 Tower 1, Avida Prime Taft ', '', 'Taft Avenue', '', 'Barangay 36', 'Pasay City', 'NCR, Fourth District', 1709, 'DE3', 'MHAH', '1', '2022-04-19', 'Ernesto Veloso', 1, 0, 0, 0, 0),
(104, 372, 'FRANE_GERALD CHRISTOPHER', 'Frane', 'Gerald Christopher', 'Gerald', 'gerald', 'EE', '', 'DE3', '1991-12-01', 'M', 'Single', '2015-02-02', 'frane-kdt/P/KHI', 'pic_372.jpg', 0.0, '07:00', 'publicTransportation', '', '', '001', 'Bravo Street', '', 'Central Signal Village', 'City of Taguig', 'NCR, Fourth District', 1630, 'DE3', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(105, 373, 'SABARILLO_NELMAR BONG', 'Sabarillo', 'Nelmar Bong', 'Bong', 'bong', 'CRY', '', 'DE3', '1993-04-22', 'M', 'Single', '2015-02-02', 'sabarillo-kdt/P/KHI', 'pic_373.jpg', 0.0, '07:00', 'motorCycle', '', '', '97-8', 'Manuel L. Quezon', '', 'Cupang', 'City of Muntinlupa', 'NCR, Fourth District', 1771, 'DE3', 'CRY', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(106, 374, 'FORTUS_DOMINI', 'Fortus', 'Domini', 'Domini', 'domini', 'TEG', '', 'DE3', '1993-07-12', 'M', 'Single', '2015-02-02', 'fortus-kdt/P/KHI', 'pic_374.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'DE3', 'TEG', '0', '2022-03-31', '', 0, 0, 0, 0, 0),
(107, 376, 'MANAOG_KAREN LORRAINE', 'Manaog', 'Karen Lorraine', 'Karen', 'karenv', 'EE', '', 'DE3', '1990-10-19', 'F', 'Married', '2015-02-02', 'vallestero-kdt/P/KHI', 'pic_376.jpg', 1.5, '06:00', 'carpool', 'Francis Martee Gulapa', '', '70', 'Naval St.', '', 'Dolores (Pob.)', 'Taytay', 'Rizal', 1920, 'DE3', 'EE', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(108, 377, 'GUICO_ALDRIN', 'Guico', 'Aldrin', 'Gibo', 'gibo', 'MHAH', '', 'DE3', '1991-08-11', 'M', 'Single', '2015-02-02', 'guico-kdt/P/KHI', 'pic_377.jpg', 0.6, '06:15', 'carpool', 'Aldrin Guico', 'Crestly Building', '', 'Perla Street', '', 'Barangay 8', 'Pasay City', 'NCR, Fourth District', 1305, 'DE3', 'MHAH', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(109, 378, 'MONTALBO_JENNELYN', 'Montalbo', 'Jennelyn', 'Jen', 'jhen', 'MHAH', '', 'DE3', '1989-12-04', 'F', 'Married', '2015-02-02', 'reyes_j-kdt/P/KHI', 'pic_378.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'DE3', 'MHAH', '0', '2022-03-31', '', 0, 0, 0, 0, 0),
(110, 381, 'FLORES_ANGELO', 'Flores', 'Angelo', 'Angelo', 'gelo', 'MHAH', '', 'DE3', '1990-06-19', 'M', 'Single', '2015-02-02', 'flores_a-kdt/P/KHI', 'pic_381.jpg', 0.0, '07:00', 'publicTransportation', '', '', '06C', 'Robin St', 'Francisville', 'Mambugan', 'City of Antipolo', 'Rizal', 1870, 'DE3', 'MHAH', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(111, 382, 'MARQUEZ_ARVIN DAVID', 'Marquez', 'Arvin David', 'Arvin', 'arvin', 'CIV', '', 'DE3', '1991-11-19', 'M', 'Married', '2015-05-11', 'marquez-kdt/P/KHI', 'pic_382.jpg', 0.0, '06:05', 'ownCar', '', '', '242', 'Natividad', '', 'San Pedro (Pob.)', 'Morong', 'Rizal', 1960, 'DE3', 'CIV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(112, 383, 'BELLEN_ABEGAIL', 'Bellen', 'Abegail', 'Abby', 'bellenabi', 'CIV', '', 'DE3', '1990-05-16', 'F', 'Single', '2015-05-11', 'bellen-kdt/P/KHI', 'pic_383.jpg', 0.0, '07:30', 'publicTransportation', '', '117 Purok 5,', 'n/a', 'Road 6', 'n/a', 'Bagong Silangan', 'Quezon City', 'NCR, Second District', 1119, 'DE3', 'CIV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(113, 384, 'GALLARDO_AL SHARIFF', 'Gallardo', 'Al Shariff', 'Al', 'al', 'ANA', '', 'DE3', '1993-06-14', 'M', 'Single', '2015-05-11', 'gallardo-kdt/P/KHI', 'pic_384.jpg', 0.0, '06:00', 'carpool', 'Al Shariff Gallardo', 'No 2B', 'No2B', 'Bonus Street', 'Chrysanthemum', 'Chrysanthemum', 'City of San Pedro', 'Laguna', 4023, 'DE3', 'ANA', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(114, 385, 'PEREZ_JEREMIA', 'Perez', 'Jeremia', 'Mia', 'mia', 'CIV', '', 'DE3', '1990-09-18', 'F', 'Single', '2015-05-11', 'perez_j-kdt/P/KHI', 'pic_385.jpg', 0.0, '09:00', 'publicTransportation', '', '', '1386-K', 'Burgos', '', 'Barangay 826', 'Paco, City of Manila', 'NCR, First District', 1007, 'DE3', 'CIV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(115, 386, 'TAN_DENNIS', 'Tan', 'Dennis', 'Dennis', 'dennistan', 'MPM', '', 'DE3', '1990-07-26', 'M', 'Single', '2015-06-01', 'tan_d-kdt/P/KHI', 'pic_386.jpg', 2.0, '06:00', 'carpool', 'Jasper Dimaapi', '', 'Block 7, Lot 31', '', 'Villa Arcadia', 'Carsadang Bago I', 'City of Imus', 'Cavite', 4103, 'DE3', 'MPM', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(116, 387, 'BALGOMA_RAMIL', 'Balgoma', 'Ramil', 'Ram', 'rbalgoma', 'MHAH', '', 'DE3', '1992-11-17', 'M', 'Single', '2015-06-01', 'balgoma-kdt/P/KHI', 'pic_387.jpg', 0.0, '06:15', 'carpool', 'Aldrin Guico', 'Unit 8', '45', 'Perla Street', '', 'Barangay 8', 'Pasay City', 'NCR, Fourth District', 1300, 'DE3', 'MHAH', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(117, 388, 'GUPIT_BERNICO', 'Gupit', 'Bernico', 'Bernie', 'bernico', 'MHAH', '', 'DE3', '1992-03-16', 'M', 'Single', '2015-06-01', 'gupit-kdt/P/KHI', 'pic_388.jpg', 0.4, '07:00', 'bicycle', '', '', '347', 'Damka', '', 'Barangay 598', 'Sampaloc, City of Manila', 'NCR, First District', 1016, 'DE3', 'MHAH', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(118, 389, 'MIRANDA_NIKKO', 'Miranda', 'Nikko', 'Nikko', 'nikkomiranda', 'MPM', '', 'DE3', '1992-03-16', 'M', 'Single', '2015-06-01', 'miranda_n-kdt/P/KHI', 'pic_389.jpg', 0.4, '06:00', 'motorCycle', '', '', '987', 'Sunnyvale St.', 'Parkplace', 'San Isidro', 'Cainta', 'Rizal', 1900, 'DE3', 'MPM', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(119, 390, 'GARCIA_CHRISTIAN JOSEPH', 'Garcia', 'Christian Joseph', 'Anjo', 'cmgarcia', 'ENV', '', 'DE3', '1991-02-10', 'M', 'Married', '2015-06-01', 'garcia_c-kdt/P/KHI', 'pic_390.jpg', 1.0, '08:30', 'publicTransportation', '', 'Dominga Dorm', 'NA', 'Dominga Street', 'NA', 'Barangay 45', 'Pasay City', 'NCR, Fourth District', 1306, 'DE3', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(120, 391, 'DALISAY_CATHERINE', 'Dalisay', 'Catherine', 'Cathy', 'catherine', 'ACT', '', 'AA', '1984-09-30', 'F', 'Married', '2015-08-06', 'austria-kdt/P/KHI', 'pic_391.jpg', 0.0, '07:00', 'carpool', 'Christopher Abuan', 'Unit 2L ', '10 Goldendale ave', '', 'Goldendale subd', 'Tinajeros', 'City of Malabon', 'NCR, Third District', 1470, 'AA', 'ACT', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(121, 393, 'DE SOTTO_FRANCIS JOHN', 'De Sotto', 'Francis John', 'Kiko', 'francis', 'MHAH', '', 'DE3', '1990-11-05', 'M', 'Single', '2015-10-01', 'desotto-kdt/P/KHI', 'pic_393.jpg', 0.0, '06:00', 'motorCycle', '', '223', '', '', '', 'Sapang Putik', 'San Ildefonso', 'Bulacan', 3010, 'DE2', 'MHAH', '1', '2022-03-31', '', 0, 0, 0, 0, 0),
(122, 394, 'BANTA_LEAH MARIEL', 'Banta', 'Leah Mariel', 'Leah', 'leah', 'MHAH', '', 'DE2', '1992-10-15', 'F', 'Single', '2015-10-01', 'banta-kdt/P/KHI', 'pic_394.jpg', 0.0, '07:00', 'publicTransportation', '', '7234', '', 'J.Victor', '', 'Pio Del Pilar', 'City of Makati', 'NCR, Fourth District', 1230, 'DE2', 'MHAH', '0', '2022-07-27', 'Erwin Tan', 0, 0, 0, 0, 0),
(123, 395, 'VILLANUEVA_GLADYS ', 'Villanueva', 'Gladys ', 'Gladys', 'Gladys', 'ENV', '', 'DE2', '1993-02-26', 'F', 'Single', '2015-10-01', 'villanueva-kdt/P/KHI', 'pic_395.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'DE2', 'ENV', '0', '2022-03-31', '', 0, 0, 0, 0, 0),
(124, 396, 'LACSA_JOHN', 'Lacsa', 'John', 'John', 'lacsa', 'MHAH', '', 'DE3', '1993-01-16', 'M', 'Single', '2015-10-01', 'lacsa-kdt/P/KHI', 'pic_396.jpg', 0.2, '06:00', 'Tony', '05:45/15:00', '3504', '', 'Gen. V. Lucban', '', 'Bangkal', 'City of Makati', 'NCR, Fourth District', 1233, 'DE3', 'MHAH', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(125, 397, 'CANTOS_RENIEL', 'Cantos', 'Reniel', 'Reniel', 'ren', 'BOI', '', 'DE2', '1993-03-11', 'M', 'Single', '2015-10-01', 'cantos-kdt/P/KHI', 'pic_397.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'DE2', 'BOI', '0', '2022-03-31', '', 0, 0, 0, 0, 0),
(126, 398, 'STA. ANA_Arnulfo', 'Sta. Ana', 'Arnulfo', 'Arnold', 'kuyaarnold', 'ADM', '', 'DRM', '1965-03-02', 'M', 'Married', '2016-04-01', '', 'pic_398.jpg', 0.0, '06:00', 'publicTransportation', '', '', '3-A, Lot 63', '', '', 'Francisco Reyes', 'Gen. Mariano Alvarez', 'Cavite', 4117, 'DRM', 'ADM', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(127, 401, 'LAUREANO_MIKI ANTONIO', 'Laureano', 'Miki Antonio', 'Miki', 'mikilaureano', 'ENV', '', 'DE3', '1993-05-06', 'M', 'Married', '2016-07-01', 'laureano_m-kdt/P/KHI', 'pic_401.jpg', 0.0, '07:00', 'motorCycle', '', '', '167B', 'Gov. Pascual St.', '', 'San Jose (Pob.)', 'City of Navotas', 'NCR, Third District', 1485, 'DE3', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(128, 402, 'ORNIDO_MARVIN JOHN', 'Ornido', 'Marvin John', 'Marvz', 'marvz', 'BOI', '', 'DE3', '1992-09-17', 'M', 'Single', '2016-07-01', 'ornido-kdt/P/KHI', 'pic_402.jpg', 1.3, '08:00', 'motorCycle', '', '', 'Block 8 Lot 3', 'Franc Lane', 'Ecotrend Villas', 'Zapote', 'City of Las Piñas', 'NCR, Fourth District', 1742, 'DE3', 'BOI', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(129, 403, 'MANGALIMAN_LAARNI', 'Mangaliman', 'Laarni', 'Lani', 'laarni', 'CEM', '', 'DE3', '1993-09-04', 'F', 'Married', '2016-07-01', 'tumamao-kdt/P/KHI', 'pic_403.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'DE3', 'CEM', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(130, 404, 'ARGENTE_GENE OWEN', 'Argente', 'Gene Owen', 'Owen', 'geneowen', 'ENV', '', 'DE3', '1991-08-17', 'M', 'Single', '2016-07-01', 'argente-kdt/P/KHI', 'pic_404.jpg', 1.4, '07:10', 'carpool', 'John David Ducay', '', '173F', 'M. Santos', '', 'Barangay 25', 'Pasay City', 'NCR, Fourth District', 1300, 'DE3', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(131, 406, 'TUMBAGA_JEFFERSON', 'Tumbaga', 'Jefferson', 'Jep', 'jep', 'CEM', '', 'DE3', '1993-07-22', 'M', 'Married', '2016-07-01', 'tumbaga-kdt/P/KHI', 'pic_406.jpg', 1.5, '08:00', 'motorCycle', '', 'Sophias Place', '509', 'B Vizcarra St.', 'Malibay', 'Barangay 169', 'Pasay City', 'NCR, Fourth District', 1300, 'DE3', 'CEM', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(132, 407, 'VILLATUYA_RUSSEL', 'Villatuya', 'Russel', 'Russel', 'rcvillatuya', 'EE', '', 'DE3', '1992-08-07', 'M', 'Single', '2016-07-01', 'villatuya-kdt/P/KHI', 'pic_407.jpg', 0.0, '07:00', 'publicTransportation', '', '', '30-5C ', 'Dalandan St.', 'San Isidro Subd.', 'Pamplona Uno', 'City of Las Piñas', 'NCR, Fourth District', 1742, 'DE3', 'EE', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(133, 409, 'DELA CRUZ_EARVIN JAMES', 'Dela Cruz', 'Earvin James', 'EJ', 'earvinjames', 'SYS', '', 'SE3', '1993-04-03', 'M', 'Single', '2016-07-01', 'delacruz-kdt/P/KHI', 'pic_409.jpg', 0.0, '06:15', 'motorCycle', '', '', '45', 'M Fernando St', 'Wawa', 'Tangos South', 'City of Navotas', 'NCR, Third District', 1489, 'SE3', 'SYS', '1', '2022-07-27', 'Erwin Tan', 1, 0, 4, 0, 1),
(134, 410, 'PARRA_ELY', 'Parra', 'Ely', 'Ely', 'elyparra', 'BOI', '', 'DE2', '1994-07-11', 'M', 'Single', '2017-03-01', 'parra-kdt/P/KHI', 'pic_410.jpg', 0.0, '08:00', 'publicTransportation', '', 'Unit 8 Raniola Apt', '45', 'Perla Street', '', 'Barangay 8', 'Pasay City', 'NCR, Fourth District', 1306, 'DE2', 'BOI', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(135, 411, 'ILAO_MARYLOU', 'Ilao', 'Marylou', 'Malou', 'malou', 'ENV', '', 'DE2', '1991-10-13', 'F', 'Single', '2017-03-01', 'manalo-kdt/P/KHI', 'pic_411.jpg', 1.7, '07:30', 'publicTransportation', '', '1FL', '1742', 'F. Guizon Street', '', 'Kasilawan', 'City of Makati', 'NCR, Fourth District', 1206, 'DE2', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(136, 412, 'RIVERA_REENAN', 'Rivera', 'Reenan', 'Reenan', 'reenan', 'ENV', '', 'DE2', '1992-10-01', 'M', 'Single', '2017-03-01', 'rivera-kdt/P/KHI', 'pic_412.jpg', 0.0, '06:30', 'publicTransportation', '', '', '173F', 'M. Santos', '', 'Barangay 25', 'Pasay City', 'NCR, Fourth District', 1300, 'DE2', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(137, 413, 'ANORICO_WENDY', 'Anorico', 'Wendy', 'Wendy', 'wendz', 'MHAH', '', 'DE2', '1991-01-22', 'F', 'Single', '2017-03-01', 'anorico-kdt/P/KHI', 'pic_413.jpg', 3.2, '07:30', 'publicTransportation', '', '', '173F', 'M. Santos', 'Leveriza', 'Barangay 25', 'Pasay City', 'NCR, Fourth District', 1300, 'DE2', 'MHAH', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(138, 414, 'ANTONIO_WILHELM DENNIS', 'Antonio', 'Wilhelm Dennis', 'Lem', 'wilhelm', 'ENV', '', 'DE2', '1994-08-05', 'M', 'Single', '2017-03-01', 'antonio-kdt/P/KHI', 'pic_414.jpg', 0.0, '06:30', 'publicTransportation', '', '', 'Block 15 Lot 6B', 'Chico', 'Doña Josefa Village', 'Almanza Uno', 'City of Las Piñas', 'NCR, Fourth District', 1750, 'DE2', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(139, 415, 'ASTRERA_PHILIP JHON', 'Astrera', 'Philip Jhon', 'Philip', 'philipj', 'ENV', '', 'DE2', '1995-11-23', 'M', 'Single', '2017-03-01', 'astrera-kdt/P/KHI', 'pic_415.jpg', 0.0, '07:30', 'publicTransportation', '', 'Unit 12', '1045A', 'Quintos Sr. St.', '', 'Barangay 505', 'Sampaloc, City of Manila', 'NCR, First District', 1008, 'DE2', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0);
INSERT INTO `emp_prof` (`fldID`, `fldEmployeeNum`, `fldName`, `fldSurname`, `fldFirstname`, `fldNick`, `fldUser`, `fldGroup`, `fldGroups`, `fldDesig`, `fldBirthDate`, `fldGender`, `fldStatus`, `fldDateHired`, `fldLotus`, `fldPic`, `fldOthers`, `fldStartTime`, `fldMOT`, `fldRemarks`, `fldUnit`, `fldHouse`, `fldStreet`, `fldSub`, `fldBrgy`, `fldCity`, `fldProv`, `fldZip`, `fldDesigStamp`, `fldGroupStamp`, `fldActiveStamp`, `fldStampDate`, `fldChecker`, `fldActive`, `fldUpload`, `fldAccess`, `fldAccessCommute`, `fldMRRSReserve`) VALUES
(140, 416, 'FLORESCA_GENE PHILIP', 'Floresca', 'Gene Philip', 'Gene', 'gene', 'CEM', '', 'DE2', '1992-11-20', 'M', 'Single', '2017-03-01', 'floresca-kdt/P/KHI', 'pic_416.jpg', 0.0, '06:30', 'publicTransportation', '', '', 'Blk 7 Lot 18', 'Santander St.', 'Villa Roma 6', 'Lias', 'Marilao', 'Bulacan', 3019, 'DE2', 'CEM', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(141, 417, 'BINAY-AN_DARYL', 'Binay-an', 'Daryl', 'Daryl', 'darylb', 'MHAH', 'MHAH/INT', 'DE2', '1994-10-24', 'M', 'Single', '2017-03-01', 'binayan-kdt/P/KHI', 'pic_417.jpg', 0.0, '07:30', 'publicTransportation', '', '77L', '', 'C. Jose', '', 'Barangay 162', 'Pasay City', 'NCR, Fourth District', 1300, 'DE2', 'MHAH', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(142, 419, 'MESIAS_MERIAM', 'Mesias', 'Meriam', 'Yamie', 'meriam', 'ADM', '', 'AAR', '1985-08-15', 'F', 'Single', '2017-09-04', 'mesias-kdt/P/KHI', 'pic_419.jpg', 0.0, '07:00', 'carpool', 'Christopher Abuan', '', '21L', 'Esguerra St.', '', 'Flores', 'City of Malabon', 'NCR, Third District', 1400, 'AAR', 'ADM', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(143, 420, 'BENEDICTO_ALVIN', 'Benedicto', 'Alvin', 'Vin', 'vin', 'ENV', '', 'DE2', '1994-10-20', 'M', 'Single', '2018-07-02', 'benedicto-kdt/P/KHI', 'pic_420.jpg', 1.0, '06:30', 'publicTransportation', '', '', '335', 'Taylo', '', 'Barangay 55', 'Pasay City', 'NCR, Fourth District', 1800, 'DE1', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(144, 421, 'NAZAR_JOHN JACOB', 'Nazar', 'John Jacob', 'Jacob', 'jjnazar', 'MHAH', '', 'DE2', '1996-01-28', 'M', 'Single', '2018-07-02', 'nazar-kdt/P/KHI', 'pic_421.jpg', 0.4, '07:00', 'motorCycle', '', '201', '3615', 'Magistrado Arellano', 'Bacood', 'Barangay 612', 'Sampaloc, City of Manila', 'NCR, First District', 1016, 'DE2', 'MHAH', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(145, 422, 'PIMENTEL_LUCKY BOY', 'Pimentel', 'Lucky Boy', 'Lux', 'lux', 'ENV', '', 'DE2', '1996-10-20', 'M', 'Single', '2018-07-02', 'pimentel-kdt/P/KHI', 'pic_422.jpg', 0.5, '06:30', 'carpool', 'John David Ducay', 'Rm. 8 Ranola Apartment', '45', 'Perla St.', '', 'Barangay 8', 'Pasay City', 'NCR, Fourth District', 1305, 'DE2', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(146, 423, 'CARO_RENSON', 'Caro', 'Renson', 'Renson', 'rensonc', 'ENV', '', 'DE2', '1995-01-15', 'M', 'Single', '2018-07-02', 'caro-kdt/P/KHI', 'pic_423.jpg', 1.0, '06:00', 'publicTransportation', '', '', '728', 'P Santos', 'Malibay', 'Barangay 169', 'Pasay City', 'NCR, Fourth District', 1300, 'DE2', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(147, 424, 'PEREZ_RENZEL', 'Perez', 'Renzel', 'Renzel', 'renzel', 'MHAH', '', 'DE2', '1994-09-09', 'M', 'Single', '2018-07-02', 'perez_r-kdt/P/KHI', 'pic_424.jpg', 0.8, '08:30', 'motorCycle', '', '', '11', 'Urrutia Avenue', '', 'Gen. T. De Leon', 'City of Valenzuela', 'NCR, Third District', 1442, 'DE2', 'MHAH', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(148, 425, 'BELEN_MARVIN', 'Belen', 'Marvin', 'Marvin', 'mbelen', 'ENV', '', 'DE2', '1994-09-22', 'M', 'Single', '2018-07-02', 'belen_m-kdt/P/KHI', 'pic_425.jpg', 1.5, '06:30', 'publicTransportation', '', '', '', 'S. De Guzman St.', '', 'Barangay 165', 'Pasay City', 'NCR, Fourth District', 1300, 'DE2', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(149, 426, 'TUAZON_KING LOUIS', 'Tuazon', 'King Louis', 'King', 'kdtuazon', 'BOI', '', 'DE2', '1992-04-14', 'M', 'Single', '2018-07-02', 'tuazon-kdt/P/KHI', 'pic_426.jpg', 3.8, '06:45', 'publicTransportation', '', '', '173F', 'M.Santos Leveriza', '', 'Barangay 25', 'Pasay City', 'NCR, Fourth District', 1300, 'DE2', 'BOI', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(150, 427, 'FERNANDEZ_JULIUS', 'Fernandez', 'Julius', 'Julius', 'julius', 'MHAH', '', 'DE2', '1994-01-02', 'M', 'Single', '2018-07-02', 'fernandez-kdt/P/KHI', 'pic_427.jpg', 1.7, '08:15', 'bicycle', '', '77L', '77', 'C.Jose', '', 'Barangay 166', 'Pasay City', 'NCR, Fourth District', 1300, 'DE2', 'MHAH', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(151, 428, 'VELASCO_VRYAN', 'Velasco', 'Vryan', 'Vryan', 'vryan', 'ENV', '', 'DE2', '1993-10-05', 'M', 'Single', '2018-07-02', 'velasco-kdt/P/KHI', 'pic_428.jpg', 1.3, '08:00', 'ownCar', '', 'EJ & Levi Bldg.', '2996', 'H. Santos', '', 'Carmona', 'City of Makati', 'NCR, Fourth District', 1207, 'DE1', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(152, 429, 'MORALITA_DENMARK', 'Moralita', 'Denmark', 'Denmark', 'dmoralita', 'ENV', '', 'DE2', '1994-09-10', 'M', 'Single', '2018-07-02', 'moralita-kdt/P/KHI', 'pic_429.jpg', 0.5, '06:30', 'publicTransportation', '', 'Unit 4B Eva\'s Apartment', '', '', '', 'Barangay 165', 'Pasay City', 'NCR, Fourth District', 1709, 'DE2', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(153, 430, 'UCOL_ZENDY GRACE', 'Ucol', 'Zendy Grace', 'Zendy', 'zendy', 'ENV', '', 'DE2', '1995-08-13', 'F', 'Single', '2018-07-02', 'ucol-kdt/P/KHI', 'pic_430.jpg', 0.3, '08:00', 'publicTransportation', '', '3FL, Veloso Building', '#30', 'Magnolia St.', 'Maricaban', 'Barangay 184', 'Pasay City', 'NCR, Fourth District', 1300, 'DE2', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(154, 432, 'MACARAAN_CHRISTIAN', 'Macaraan', 'Christian', 'Christian', 'cmacaraan', 'ENV', '', 'DE2', '1993-12-24', 'M', 'Single', '2018-07-02', 'macaraan-kdt/P/KHI', 'pic_432.jpg', 2.0, '08:30', 'motorCycle', '', 'N/A', 'BLOCK 10 LOT 6', 'N/A', 'Amaia Scape General Trias', 'Santiago', 'City of General Trias', 'Cavite', 4107, 'DE2', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(155, 433, 'RAMOS_ALYSSA', 'Ramos', 'Alyssa', 'Alyssa', 'alyssa', 'MHAH', '', 'DE2', '1995-09-04', 'F', 'Single', '2018-07-02', 'ramos-kdt/P/KHI', 'pic_433.jpg', 0.0, '07:00', 'publicTransportation', '', '', '1677A', 'Dian Street', '', 'San Isidro', 'City of Makati', 'NCR, Fourth District', 1234, 'DE2', 'MHAH', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(156, 434, 'PILIS_VILMER', 'Pilis', 'Vilmer', 'Vilmer', 'vilmer', 'ENV', '', 'DE2', '1993-09-12', 'M', 'Single', '2018-07-02', 'pilis-kdt/P/KHI', 'pic_434.jpg', 1.6, '06:30', 'publicTransportation', '', 'Unit 4F , 1278 Residences', '1278', 'Batangas ', '', 'San Isidro', 'City of Makati', 'NCR, Fourth District', 1234, 'DE2', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(157, 435, 'BASIBAS_KERSTIN PAULA', 'Basibas', 'Kerstin Paula', 'Kerstin', 'kbasibas', 'ENV', '', 'DE2', '1995-02-03', 'F', 'Single', '2018-07-02', 'basibas-kdt/P/KHI', 'pic_435.jpg', 0.8, '06:00', 'carpool', 'Aldrin Guico', '', '37', 'Perla Street', '', 'Barangay 8', 'Pasay City', 'NCR, Fourth District', 1300, 'DE2', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(158, 436, 'VIÑAS_EUGENE', 'Viñas', 'Eugene', 'Eugene', 'eugene', 'ENV', '', 'DE2', '1994-03-15', 'M', 'Single', '2018-07-02', 'vinas-kdt/P/KHI', 'pic_436.jpg', 1.4, '06:30', 'bicycle', '', '53H', '', 'J.Ruiz Street', '', 'Salapan', 'City of San Juan', 'NCR, Second District', 1500, 'DE2', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(159, 437, 'CALLORES_DICK FRANCIS', 'Callores', 'Dick Francis', 'Dick', 'dickfrancis', 'ENV', '', 'DE2', '1993-10-27', 'M', 'Single', '2018-07-02', 'callores-kdt/P/KHI', 'pic_437.jpg', 1.7, '08:30', 'bicycle', '', 'Cruz Appartment', '77L', 'Clemante Jose', 'Malibay', 'Barangay 166', 'Pasay City', 'NCR, Fourth District', 1300, 'DE1', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(160, 438, 'REYES_JUAN CARLOS', 'Reyes', 'Juan Carlos', 'JC', 'jc', 'ENV', '', 'DE2', '1994-09-19', 'M', 'Single', '2018-07-02', 'reyes_jc-kdt/P/KHI', 'pic_438.jpg', 1.7, '06:00', 'carpool', 'Jasper Dimaapi', '', '93', '', '', 'Malagasang I-B', 'City of Imus', 'Cavite', 4103, 'DE2', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(161, 439, 'ARROYO_MICAH CAMILLE', 'Arroyo', 'Micah Camille', 'Micah', 'carroyo', 'IT', '', 'IT-E2', '1997-09-13', 'F', 'Single', '2018-07-02', 'arroyo-kdt/P/KHI', 'pic_439.jpg', 0.0, '07:00', 'publicTransportation', '', 'Bldg. 3', 'Sapari Condo.', 'Osmeña Highway', '', 'Barangay 769', 'Santa Ana, City of Manila', 'NCR, First District', 1017, 'IT-E1', 'IT', '1', '2022-03-31', '', 1, 0, 4, 0, 1),
(162, 440, 'PANGINBAYAN_ROCHELLE', 'Panginbayan', 'Rochelle', 'Chelle', 'chelly', 'IT', '', 'IT-E2', '1997-07-20', 'F', 'Single', '2018-07-02', 'panginbayan-kdt/P/KHI', 'pic_440.jpg', 0.0, '06:30', 'carpool', 'John David Ducay', 'Unit C3', '179', 'Porvenir St.', 'N/A', 'Barangay 20', 'Pasay City', 'NCR, Fourth District', 1302, 'IT-E1', 'IT', '1', '2022-03-31', '', 1, 0, 4, 0, 1),
(163, 444, 'TOBIAS_KENNETH', 'Tobias', 'Kenneth', 'Ken', 'ken', 'CIV', '', 'DE2', '1997-07-20', 'M', 'Single', '2018-10-01', 'tobias_k-kdt/P/KHI', 'pic_444.jpg', 0.0, '07:20', 'publicTransportation', '', '', '54', 'k6', '', 'West Kamias', 'Quezon City', 'NCR, Second District', 1102, 'DE2', 'CIV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(164, 445, 'HONRADO_RUTH ANNE', 'Honrado', 'Ruth Anne', 'Ruth', 'ruth', 'ANA', 'ANA/INT', 'DE2', '1992-04-09', 'F', 'Single', '2018-10-01', 'honrado-kdt/P/KHI', 'pic_445.jpg', 0.0, '06:00', 'carpool', 'Jasper Dimaapi', '317', '', 'CBI SITE', '', 'Anabu I-B', 'City of Imus', 'Cavite', 4103, 'DE2', 'ANA', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(165, 446, 'TAKENAKA_YUKIHIRO', 'Takenaka', 'Yukihiro', '', 'takenaka_yu', 'ADM', '', 'KDTP', '1965-11-25', 'M', '', '2016-11-25', 'takenaka_yu-kdt/P/KHI', 'pic_446.jpg', 0.0, '07:30', 'Tony', '07:15/16:30', 'SixSenses Residence', '6H, Tower 2', 'Diosdado Macapagal Blvd', '-', 'Barangay 76', 'Pasay City', 'NCR, Fourth District', 1300, 'KDTP', 'ADM', '1', '2022-03-31', '', 1, 1, 4, 1, 0),
(166, 447, 'MEDRANO_MARCO', 'Medrano', 'Marco', 'Marco', 'maco', 'PIP', '', 'DE1', '1997-10-04', 'M', 'Single', '2019-07-01', 'medrano-kdt/P/KHI', 'pic_447.jpg', 0.0, '06:30', 'publicTransportation', '', '', '79', 'J. Marzan ', '', 'Barangay 422', 'Sampaloc, City of Manila', 'NCR, First District', 1013, 'DE1', 'PIP', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(167, 448, 'BUSTON_CHERRY MAE ', 'Buston', 'Cherry Mae ', 'Che', 'che', 'PIP', '', 'DE1', '1996-03-08', 'F', 'Single', '2019-07-01', 'soliven-kdt/P/KHI', 'pic_448.jpg', 0.0, '07:00', 'publicTransportation', '', '', 'LOT 18 BLOCK 152', 'ARAGO STREET', '', 'Central Bicutan', 'City of Taguig', 'NCR, Fourth District', 1630, 'DE1', 'PIP', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(168, 449, 'VIADO_MEYRVIN', 'Viado', 'Meyrvin', 'Meyrvin', 'meyrvin', 'PIP', '', 'DE1', '1996-05-11', 'M', 'Single', '2019-07-01', 'viado-kdt/P/KHI', 'pic_449.jpg', 0.0, '08:00', 'publicTransportation', '', 'Aina\'s Space Condominium', '1226', 'J. Barlin Street', '', 'Barangay 465', 'Sampaloc, City of Manila', 'NCR, First District', 1015, 'DE1', 'PIP', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(169, 450, 'CASEM_KIMBERLY', 'Casem', 'Kimberly', 'Kim', 'kimmy', 'PIP', '', 'DE1', '1995-04-19', 'F', 'Single', '2019-07-01', 'casem-kdt/P/KHI', 'pic_450.jpg', 0.0, '07:30', 'publicTransportation', '', '3L8 Crestly Bldg.', '37', 'Perla St.', '', 'Barangay 8', 'Pasay City', 'NCR, Fourth District', 1300, 'DE1', 'PIP', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(170, 451, 'GUIAO _NEIL STEPHEN ', 'Guiao ', 'Neil Stephen ', 'Neil', 'guiao', 'PIP', '', 'ADE', '1995-10-22', 'M', 'Single', '2019-07-01', 'guiao-kdt/P/KHI', 'pic_451.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'ADE', 'PIP', '0', '2022-03-31', '', 0, 0, 0, 0, 0),
(171, 452, 'NIGOS_SCOTTEE JAIRUS', 'Nigos', 'Scottee Jairus', 'Scottee', 'scotty', 'ANA', '', 'DE1', '1997-10-28', 'M', 'Single', '2019-07-01', 'nigos-kdt/P/KHI', 'pic_452.jpg', 0.0, '07:30', 'publicTransportation', '', '14E San Lorenzo Place', 'Tower 3', 'Chino Roces Ave., EDSA Cor.', 'NA', 'Bangkal', 'City of Makati', 'NCR, Fourth District', 1233, 'DE1', 'ANA', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(172, 454, 'ARMAS_KENN JOHN', 'Armas', 'Kenn John', 'Ken', 'armas', 'BOI', '', 'DE1', '1994-06-01', 'M', 'Single', '2019-07-01', 'armas-kdt/P/KHI', 'pic_454.jpg', 0.0, '08:00', 'publicTransportation', '', 'PNR Dorm', '-', 'Gen San Miguel St.', 'Sangandaan', 'Barangay 5', 'City of Caloocan', 'NCR, Third District', 1408, 'DE1', 'BOI', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(173, 455, 'MANALO_VINCEN', 'Manalo', 'Vincen', 'Vincen', 'vincen', 'ENV', '', 'DE1', '1996-06-01', 'M', 'Single', '2019-07-01', 'manalo_v-kdt/P/KHI', 'pic_455.jpg', 0.9, '06:30', 'publicTransportation', '', '308 Studio A Residences', '', 'Mariveles Street', '', 'Highway Hills', 'City of Mandaluyong', 'NCR, Second District', 1550, 'ADE', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(174, 456, 'RIVERA_MAX VINCENT', 'Rivera', 'Max Vincent', 'Max', 'maxxs', 'ENV', '', 'DE1', '1995-05-14', 'M', 'Single', '2019-07-01', 'rivera_m-kdt/P/KHI', 'pic_456.jpg', 0.0, '08:00', 'motorCycle', '', '', '214', 'Santan St.', '', 'Wawa', 'City of Taguig', 'NCR, Fourth District', 1636, 'DE1', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(175, 459, 'CUTARAN_RENNEL MAE', 'Cutaran', 'Rennel Mae', 'Rennel', 'rennel', 'ENV', '', 'ADE', '1997-12-11', 'F', 'Single', '2021-07-12', 'cutaran-kdt/P/KHI', 'pic_459.jpg', 0.0, '07:00', 'carpool', 'Joseph Michael Macalalad', 'Bautista Pad', 'Lot 28 Blk 13', 'Cordillera St.', '', 'Pinagsama', 'City of Taguig', 'NCR, Fourth District', 1630, 'ADE', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(176, 460, 'BERONGOY_EURJHON', 'Berongoy', 'Eurjhon', 'Eur', 'eurjhon', 'ENV', '', 'ADE', '1998-08-19', 'M', 'Single', '2021-07-12', 'berongoy-kdt/P/KHI', 'pic_460.jpg', 0.0, '06:00', 'carpool', 'Lorenzo Diaz', '481', '', 'F. Legaspi', '', 'Maybunga', 'City of Pasig', 'NCR, Second District', 1607, 'ADE', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(177, 461, 'BAYQUEN_HANNAH MILLACE', 'Bayquen', 'Hannah Millace', 'Hannah', 'hannah', 'ENV', '', 'ADE', '1997-05-20', 'F', 'Single', '2021-07-12', 'bayquen-kdt/P/KHI', 'pic_461.jpg', 0.0, '07:00', 'publicTransportation', '', '704C', 'Solano Hills', 'Villonco St.', '', 'Sucat', 'City of Muntinlupa', 'NCR, Fourth District', 1770, 'ADE', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(178, 462, 'SANTOS_LUIZE NICOLE', 'Santos', 'Luize Nicole', 'Lui', 'luize', 'ENV', '', 'ADE', '1998-10-08', 'M', 'Single', '2021-07-12', 'santos-kdt/P/KHI', 'pic_462.jpg', 0.0, '06:00', 'publicTransportation', '', '', 'A-55', 'Ramos Village', '', 'Manggahan', 'City of Pasig', 'NCR, Second District', 1611, 'ADE', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(179, 463, 'REYES_RIZCHELLE', 'Reyes', 'Rizchelle', 'Riz', 'riz', 'ENV', '', 'ADE', '1999-11-14', 'F', 'Single', '2021-07-12', 'reyes_r-kdt/P/KHI', 'pic_463.jpg', 0.0, '06:00', 'publicTransportation', '', 'NA', '519', 'Vergel St.', 'NA', 'Barangay 113', 'Pasay City', 'NCR, Fourth District', 1300, 'ADE', 'ENV', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(180, 464, 'COQUIA_JOSHUA MARI', 'Coquia', 'Joshua Mari', 'Joshua', 'josh', 'SYS', '', 'ASE', '1999-08-15', 'M', 'Single', '2021-07-12', 'coquia-kdt/P/KHI', 'pic_464.jpg', 0.0, '06:00', 'publicTransportation', '', '', '79-G', '15th Avenue', '', 'Socorro', 'Quezon City', 'NCR, Second District', 1109, 'ASE', 'SYS', '1', '2022-03-31', '', 1, 1, 4, 1, 1),
(181, 465, 'PETATE_FELIX EDWIN', 'Petate', 'Felix Edwin', 'Felix', 'felix', 'SYS', '', 'SE1', '1992-03-14', 'M', 'Single', '2021-07-12', 'petate-kdt/P/KHI', 'pic_465.jpg', 5.7, '06:00', 'publicTransportation', '', '', '1840 J', 'Champaca St.', 'Kahilum 1', 'Barangay 870', 'Pandacan, City of Manila', 'NCR, First District', 1011, 'SE1', 'SYS', '1', '2022-07-27', 'Erwin Tan', 1, 1, 4, 1, 1),
(182, 466, 'AGANAN_ALVIN JOHN', 'Aganan', 'Alvin John', 'Alvin', 'alvinjohn', 'SYS', '', 'ASE', '1998-07-28', 'M', 'Single', '2021-07-12', 'aganan-kdt/P/KHI', 'pic_466.jpg', 0.4, '08:00', 'motorCycle', '', 'Unit P', '43', 'Mindanao Avenue', 'N/A', 'Bagong Pag-asa', 'Quezon City', 'NCR, Second District', 1128, 'ASE', 'SYS', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(183, 467, 'CAMUNGGOL_ADLRIN JERICK', 'Camunggol', 'Adlrin Jerick', 'Aldrin', 'aldrin', 'BOI', '', 'ADE', '1999-04-01', 'M', 'Single', '2021-07-12', 'camunggol-kdt/P/KHI', 'pic_467.jpg', 0.3, '06:00', 'publicTransportation', '', '', '620', 'Gamban', '', 'Barangay 138', 'Pasay City', 'NCR, Fourth District', 1300, 'ADE', 'BOI', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(184, 468, 'GAMEZ_AARON GODFREY', 'Gamez', 'Aaron Godfrey', 'Ron', 'aarongamez', 'MIL', '', 'ADE', '1998-08-08', 'M', 'Single', '2021-07-12', 'gamez-kdt/P/KHI', 'pic_468.jpg', 0.0, '06:30', 'publicTransportation', '', '', '2086', 'Capt. M. Reyes', '', 'Pio Del Pilar', 'City of Makati', 'NCR, Fourth District', 1230, 'ADE', 'MIL', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(185, 10008, 'CHIBA_TATSUROU', 'Chiba', 'Tatsurou', '', 'chiba_ta', '-', '', 'ADE', '0000-00-00', 'M', '', '0000-00-00', '', 'pic_10008.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'ADE', '-', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(186, 10018, 'UENO_RYOSUKE', 'Ueno', 'Ryosuke', '', 'ueno_r', '-', '', 'DM', '0000-00-00', 'M', '', '0000-00-00', '', 'pic_10018.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'DM', '-', '1', '2022-03-31', '', 1, 0, 4, 1, 0),
(187, 10035, 'IWAMURA_MUNECHIYO', 'Iwamura', 'Munechiyo', '', 'iwamura_m', '-', '', 'SV', '0000-00-00', 'M', '', '0000-00-00', '', 'pic_10035.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'SV', '-', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(188, 446, 'PRESIDENT_KDT', 'President', 'Kdt', '', 'president', 'ADM', '', 'KDTP', '1965-11-25', 'M', 'Single', '0000-00-00', 'takenaka_yu-kdt/P/KHI', 'pic_446.jpg', 0.0, '07:30', 'Tony', '07:15/16:30', 'SixSenses Residence', '6H, Tower 2', 'Diosdado Macapagal Blvd', '-', 'Barangay 76', 'Pasay City', 'NCR, Fourth District', 1300, 'KDTP', 'ADM', '1', '2022-03-31', '', 1, 1, 4, 1, 0),
(189, 446, 'PRESIDENT_KDT', 'President', 'Kdt', '', 'kdtpresident', 'ADM', '', 'KDTP', '1965-11-25', 'M', 'Single', '0000-00-00', 'takenaka_yu-kdt/P/KHI', 'pic_446.jpg', 0.0, '07:30', 'Tony', '07:15/16:30', 'SixSenses Residence', '6H, Tower 2', 'Diosdado Macapagal Blvd', '-', 'Barangay 76', 'Pasay City', 'NCR, Fourth District', 1300, 'KDTP', 'ADM', '1', '2022-03-31', '', 1, 1, 4, 1, 0),
(190, 30001, 'Yonezawa_', 'Yonezawa', '', '', 'yonezawa-bnc', 'KHI-ITS', '', '-', '0000-00-00', 'M', '-', '0000-00-00', '-', '-', 0.0, '', '', '', '', '', '', '', '', '', '', 0, '-', 'KHI-ITS', '1', '2022-03-31', '', 1, 0, 0, 0, 0),
(192, 2002, 'AMPIG_Rommel', 'Ampig', 'Rommel', 'Rommel', 'rommel', 'MIL', 'MIL/CEM/INT/MPM/ETCL', 'CTE', '1972-01-15', 'M', 'Married', '2022-04-01', 'ampig-kdt/P/KHI', 'pic_2002.jpg', 24.2, '08:00', 'publicTransportation', '', '', 'Blk 21 Lot 5', '', 'Crystal East Valley', 'Mambog', 'Binangonan', 'Rizal', 1940, 'CTE', 'MIL', '1', '2022-04-19', 'Ernesto Veloso', 1, 1, 3, 0, 0),
(193, 2001, 'LAUREANO_Antonio', 'Laureano', 'Antonio', 'Toni', 'toni', 'ADM', '', 'CSAD', '1956-07-05', 'M', 'Married', '2021-07-01', 'laureano-kdt/P/KHI', 'pic_2001.jpg', 32.2, '07:00', 'Rick', '06:00/16:00', '-', '13 ', 'P. GABRIEL', '-', 'San Jose (Pob.)', 'City of Navotas', 'NCR, Third District', 1409, 'CSAD', 'ADM', '1', '2022-04-19', 'Ernesto Veloso', 1, 1, 4, 1, 0),
(194, 469, 'Arabilla Jr._Joel', 'Arabilla Jr.', 'Joel', 'joel', 'joelarabilla', 'MIL', '', 'PDE', '1999-08-12', 'M', 'Single', '2022-07-01', 'arabilla-kdt/P/KHI', 'pic_469.jpg', 0.0, '07:00', 'publicTransportation', '', '', '840', 'Oroquieta', '', 'Barangay 310', 'Santa Cruz, City of Manila', 'NCR, First District', 1014, 'PDE', 'MIL', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(195, 470, 'Leguin_Aries', 'Leguin', 'Aries', 'Aries', 'ariesleguin', 'MHAH', '', 'PDE', '1999-05-11', 'M', 'Single', '2022-07-01', 'leguin-kdt/P/KHI', 'pic_470.jpg', 1.0, '07:00', 'publicTransportation', '', '4A Haynes Residences', 'N/A', 'P. Santos', 'N/A', 'Barangay 173', 'Pasay City', 'NCR, Fourth District', 0, 'PDE', 'MHAH', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(196, 471, 'Chavez_Mark Rian', 'Chavez', 'Mark Rian', 'Mark Rian', 'markrian', 'PIP', '', 'PDE', '1997-09-15', 'M', 'Single', '2022-07-01', 'chavez-kdt/P/KHI', 'pic_471.jpg', 0.0, '07:00', 'publicTransportation', '', '810 & Lindonburg Residences', '691', 'M.V. Delos Santos', '', 'Barangay 400', 'Sampaloc, City of Manila', 'NCR, First District', 1008, 'PDE', 'PIP', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(197, 472, 'Lazaro_Nelson', 'Lazaro', 'Nelson', 'nelson', 'nelson', 'CEM', '', 'PDE', '1993-07-14', 'M', 'Single', '2022-07-01', 'lazaro_n-kdt/P/KHI', 'pic_472.jpg', 0.0, '07:00', 'publicTransportation', '', 'N/A', '27', 'BUENAVENTURA', 'N/A', 'Tangos North', 'City of Navotas', 'NCR, Third District', 1489, 'PDE', 'CEM', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(198, 473, 'Domaoal_Kenneth', 'Domaoal', 'Kenneth', 'Kenneth', 'kennethdomaoal', 'ENV', '', 'PDE', '1998-07-28', 'M', 'Single', '2022-07-01', 'domaoal-kdt/P/KHI', 'pic_473.jpg', 0.7, '07:00', 'publicTransportation', '', '', '1901 K Interior 29', 'Zamora St', '', 'Barangay 842', 'Pandacan, City of Manila', 'NCR, First District', 1011, 'PDE', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(199, 474, 'Segovia_Nicole Alysson', 'Segovia', 'Nicole Alysson', 'Nicole ', 'nicole', 'ENV', '', 'PDE', '1996-01-23', 'F', 'Single', '2022-07-01', 'segovia-kdt/P/KHI', 'pic_474.jpg', 2.3, '07:00', 'publicTransportation', '', '1821 Cityland MET II', '', 'Cor. Dela Rosa St.', '', 'Pio Del Pilar', 'City of Makati', 'NCR, Fourth District', 1230, 'PDE', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(200, 475, 'Del Rosario_Jay-R', 'Del Rosario', 'Jay-R', 'Jay-R', 'jayr', 'PIP', '', 'PDE', '1999-04-27', 'M', 'Single', '2022-07-01', 'delrosario-kdt/P/KHI', 'pic_475.jpg', 0.0, '07:00', 'motorCycle', '', '617', '', ' FLEXIHOMES', 'BLISS', 'Rosario', 'City of Pasig', 'NCR, Second District', 1609, 'PDE', 'PIP', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(201, 486, 'Maximo_Carl Rey', 'Maximo', 'Carl Rey', 'Carl Rey', 'carlrey', 'CHE', '', 'PDE', '1994-11-16', 'M', 'Single', '2022-07-01', 'maximo-kdt/P/KHI', 'pic_486.jpg', 0.0, '07:00', 'publicTransportation', '', '', 'Blk-139 Lot12', 'Rajah Sumakwel', '', 'Upper Bicutan', 'City of Taguig', 'NCR, Fourth District', 1633, 'PDE', 'CHE', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(202, 477, 'Callanta_Von Joemar', 'Callanta', 'Von Joemar', 'Von Joemar', 'vonjoemar', 'PIP', '', 'PDE', '1997-07-12', 'M', 'Single', '2022-07-01', 'callanta-kdt/P/KHI', 'pic_477.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', 0, 'PDE', 'PIP', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(203, 478, 'Bamba_Angelo Justin', 'Bamba', 'Angelo Justin', 'Angelo Justin', 'angelobamba', 'MHAH', '', 'PDE', '1996-09-27', 'M', 'Single', '2022-07-01', 'bamba-kdt/P/KHI', 'pic_478.jpg', 0.2, '07:00', 'publicTransportation', '', '', '46', 'Senegal', 'Greenheights Phase 3', 'Nangka', 'City of Marikina', 'NCR, Second District', 1808, 'PDE', 'MHAH', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(204, 479, 'Abella_Sean Vinze', 'Abella', 'Sean Vinze', 'Sean Vinze', 'seanvinze', 'ENV', '', 'PDE', '1998-12-03', 'M', 'Single', '2022-07-01', 'abella-kdt/P/KHI', 'pic_479.jpg', 0.0, '07:00', 'publicTransportation', '', '', '', '', '', 'Malibay', 'Pasay City', 'NCR, Fourth District', 1300, 'PDE', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(205, 480, 'Tamayo_Christian Mari', 'Tamayo', 'Christian Mari', 'Christian Mari', 'christianmari', 'BOI', '', 'PDE', '1998-12-29', 'M', 'Single', '2022-07-01', 'tamayo-kdt/P/KHI', 'pic_480.jpg', 0.0, '06:30', 'publicTransportation', '', '', '18', 'Sampaguita A', 'Sun Valley', 'Barangay 197', 'Pasay City', 'NCR, Fourth District', 1301, 'PDE', 'BOI', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(206, 481, 'Tan Pian_John Meynard', 'Tan Pian', 'John Meynard', 'John Meynard', 'johnmeynard', 'ENV', '', 'PDE', '1998-10-05', 'M', 'Single', '2022-07-01', 'tanpian-kdt/P/KHI', 'pic_481.jpg', 0.0, '07:00', 'publicTransportation', '', '105b', 'zone 7', 'samson road', 'na', 'Barangay 73', 'City of Caloocan', 'NCR, Third District', 1421, 'PDE', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(207, 482, 'Ramirez_Xavier Dwight', 'Ramirez', 'Xavier Dwight', 'Xavier Dwight', 'xavierdwight', 'PIP', '', 'PDE', '1998-12-17', 'M', 'Single', '2022-07-01', 'ramirez-kdt/P/KHI', 'pic_482.jpg', 0.0, '07:00', 'publicTransportation', '', '1754', 'B.', 'Perfecto', '', 'Barangay 53', 'Tondo I/II, City of Manila', 'NCR, First District', 1012, 'PDE', 'PIP', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(208, 483, 'Bautista_Anne Wilyn', 'Bautista', 'Anne Wilyn', 'Anne Wilyn', 'annewilyn', 'ENV', '', 'PDE', '1998-12-17', 'F', 'Single', '2022-07-01', 'bautista_anne-kdt/P/KHI', 'pic_483.jpg', 0.0, '07:00', 'publicTransportation', '', 'Haynes Residences', '', 'P. Santos', '', 'Barangay 177', 'Pasay City', 'NCR, Fourth District', 1300, 'PDE', 'ENV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(209, 484, 'Jonson_Edgar Joseph', 'Jonson', 'Edgar Joseph', 'Edgar', 'edgar', 'EE', '', 'PDE', '1997-08-31', 'M', 'Single', '2022-07-01', 'jonson-kdt/P/KHI', 'pic_484.jpg', 0.0, '07:00', 'publicTransportation', '', '', '137', '3RD STREET', '', 'Barangay 111', 'City of Caloocan', 'NCR, Third District', 1400, 'PDE', 'EE', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(210, 485, 'Pangilinan_Seanne Kyle', 'Pangilinan', 'Seanne Kyle', 'Seanne Kyle', 'seannekyle', 'CIV', '', 'PDE', '1999-09-09', 'M', 'Single', '2022-07-01', 'pangilinan-kdt/P/KHI', 'pic_485.jpg', 0.0, '07:00', 'publicTransportation', '', '559A', '559A', 'Vicente Cruz', '', 'Barangay 448', 'Sampaloc, City of Manila', 'NCR, First District', 1008, 'PDE', 'CIV', '1', '2022-07-27', 'Erwin Tan', 1, 0, 0, 0, 0),
(211, 487, 'Medrano_Collene Keith', 'Medrano', 'Collene Keith', 'Collene', 'Collene ', 'SYS', '', 'PSE', '1999-01-13', 'F', 'Single', '2022-08-15', 'medrano_c-kdt/P/KHI', 'pic_487.jpg', 0.0, '07:00', 'publicTransportation', '', '', '14', 'San Juan', '', 'Gulod', 'Quezon City', 'NCR, Second District', 1117, '', '', '', NULL, '', 1, 0, 0, 0, 0),
(212, 488, 'Gulam_Glenda Ann', 'Gulam', 'Glenda Ann', 'Glenda', 'Glenda', 'SYS', '', 'PSE', '2000-03-27', 'F', 'Single', '2022-08-15', 'gulam-kdt/P/KHI', 'pic_488.jpg', 0.0, '', '', '', '', '', '', '', '', '', '', NULL, '', '', '', NULL, '', 1, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `kdtbu`
--

CREATE TABLE `kdtbu` (
  `fldID` int(11) NOT NULL,
  `fldBU` varchar(15) NOT NULL,
  `fldBUName` varchar(100) NOT NULL,
  `fldDepartment` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kdtbu`
--

INSERT INTO `kdtbu` (`fldID`, `fldBU`, `fldBUName`, `fldDepartment`) VALUES
(1, 'ACT', 'Accounting Group', 'Admin/Accounting'),
(2, 'ADM', 'Admin', 'Admin/Accounting'),
(3, 'ANA', 'Analysis Group', 'Solution'),
(5, 'CHE', 'Chemical Group', 'Chemical and Cryogenic'),
(6, 'CIV', 'Civil Group', 'Civil'),
(7, 'CEM', 'Cement Group', 'Industrial Plant'),
(8, 'CRY', 'Cryogenic Group', 'Chemical and Cryogenic'),
(13, 'ENV', 'Environmental Group', 'Environmental'),
(14, 'ETCL', 'EarthTechnica Co., Ltd. Group', 'Industrial Plant'),
(15, 'IT', 'IT Group', 'Solution'),
(16, 'MPM', 'Machine Propulsion Group', 'Industrial Plant'),
(17, 'MHAH', 'Material Handling Group', 'MH/AH and Tunneling'),
(18, 'MIL', 'Mill Group', 'Industrial Plant'),
(19, 'MNG', 'Managerial Group', 'Admin/Accounting'),
(20, 'PIP', 'Piping Group', 'Piping'),
(21, 'SYS', 'Systems Group', 'Solution'),
(22, 'TEG', 'Tunneling Equipment Group', 'MH/AH and Tunneling'),
(23, 'SHI', 'Ship Group', 'Solution'),
(24, 'EE', 'Electrical Engineering Group', 'Electrical'),
(25, 'BOI', 'Boiler Group', 'Boiler'),
(28, 'INT', 'Inventor Group', NULL),
(29, 'KHI-ITS', 'KHI-ITS', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kdtholiday`
--

CREATE TABLE `kdtholiday` (
  `fldID` int(20) NOT NULL,
  `fldDate` date NOT NULL,
  `fldHoliday` varchar(100) NOT NULL,
  `fldHolidayType` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kdtholiday`
--

INSERT INTO `kdtholiday` (`fldID`, `fldDate`, `fldHoliday`, `fldHolidayType`) VALUES
(1, '2022-01-01', 'New Year\'s Day', 0),
(2, '2022-01-31', 'KDT SWAP Holiday - Chinese New Year', 1),
(3, '2022-02-25', 'EDSA People Power Anniversary', 1),
(4, '2022-04-09', 'Araw ng Kagitingan', 0),
(5, '2022-04-14', 'Maundy Thursday', 0),
(6, '2022-04-15', 'Good Friday', 0),
(7, '2022-04-16', 'Black Saturday', 1),
(8, '2022-05-02', 'Eid\'l Fitr', 0),
(9, '2022-05-09', 'Election Day', 0),
(10, '2022-08-29', 'National Heroes Day', 0),
(11, '2022-10-31', 'KDT SWAP Holiday - All Saints\' Day', 1),
(12, '2022-12-01', 'KDT SWAP Holiday - Bonifacio Day', 0),
(13, '2022-12-02', 'Pasay Day', 0),
(14, '2022-12-09', 'KDT SWAP Holiday - Feast of the Immaculate Conception', 1),
(15, '2022-12-29', 'KDT SWAP Non-Working - Dec 17', 0),
(16, '2022-12-30', 'Rizal Day', 0);

-- --------------------------------------------------------

--
-- Table structure for table `kdtlogin`
--

CREATE TABLE `kdtlogin` (
  `fldID` int(10) NOT NULL,
  `fldUser` varchar(100) NOT NULL,
  `fldEmployeeNum` int(20) NOT NULL,
  `fldUserHash` varchar(200) NOT NULL,
  `fldPw` varchar(100) NOT NULL DEFAULT 'kdtpass',
  `fldOutlook` varchar(100) NOT NULL,
  `fldLotus` varchar(100) NOT NULL,
  `fldOTP` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kdtlogin`
--

INSERT INTO `kdtlogin` (`fldID`, `fldUser`, `fldEmployeeNum`, `fldUserHash`, `fldPw`, `fldOutlook`, `fldLotus`, `fldOTP`) VALUES
(1, 'toni', 2001, '$2y$10$YHGU1/5xkcVmTBmfb6uq4eb80FgodUA7pRajr9/pnazfVLHID2W2u', 'kdtpass', 'laureano-kdt@corp.khi.co.jp', 'laureano-kdt/P/KHI', '0eiKLbr9zmhvZwoCP8Y6'),
(2, 'van', 8, '$2y$10$Nj4LQMUpKlLO1dGRdPDfK.aXfWl8WD/ZR60EthXgPicWxQhGTzNo6', 'kdtpass', 'panado-g1@hg.khi.co.jp', 'panado-g1/P/KHI', ''),
(3, 'khi', 10, '$2y$10$PVNENj88jlir50AaMtmOOusD8/wE17lUbx11P72ly8mDr7CQfOS.a', '$2y$10$6TLL4iI5livgB/6FR4kWpelIANj3agQVON1mfK8unUeZMGOSEI3ci', 'tan-g1@hg.khi.co.jp', 'tan-g1/P/KHI', ''),
(4, 'wilson', 18, '$2y$10$X120VSP3AtY9I8mQkKQmiu6ft5Y2.GzJ9y/62hXac2pc1GhHhdarC', '$2y$10$8hX2lpPP0hD22Q5rUNXqNOYf.6IomakPIwVWlM3IziA6BAelRbjJa', 'matibag-kdt@corp.khi.co.jp', 'matibag-kdt/P/KHI', ''),
(5, 'oliver', 25, '$2y$10$6f53wXuxG/zjMa2XMBGlVu5APGsJw42McKCYKBm0x4f0Pz8A07hWe', '$2y$10$CUTqCJ88oL3fiyaEmi1cEet9fX22ViYLHbtmqNnwgiQxieQJkuWTi', 'derigay-g1@hg.khi.co.jp', 'derigay-g1/P/KHI', ''),
(6, 'fher', 30, '$2y$10$juG708U9nqoPpDGnVlvjD.dBhij9D.CL604M39LAQ3EWt7/VrD1RG', '$2y$10$RfDezeI0bi6vun0luh9xhOYt4D18VNoKrC7s/9/JXkhkqNk1flERC', 'abuan-kdt@corp.khi.co.jp', 'abuan-kdt/P/KHI', ''),
(7, 'llanes', 37, '$2y$10$Anaxum6hfmA2oFoDdI1nA.FcbFIO.MD3a2UUF.V7GKC2uvbdqnNeK', '$2y$10$4zlvSpUzsC80/EV9UGQVnePihpNpeji4BDdsyYWmuTi4MWhdBLHCO', 'llanes-kdt@corp.khi.co.jp', 'llanes-kdt/P/KHI', ''),
(8, 'aris', 40, '$2y$10$xjT5DVwhUTUrkzpNsT152OIvG7osFgUN08pWHsflfiH1tYpTfeRy2', '$2y$10$O8.gocsTncybX62k.Nuw8uDWfs1B9AAj2IuitigW7LTsjT56FlE46', 'cabello-kdt@corp.khi.co.jp', 'cabello-kdt/P/KHI', ''),
(9, 'rommel', 2002, '$2y$10$pviTs8QEylm0VX2CJVOEWevmIbGoKWkiGxqZmmmzZC9z/P78eLDA.', '$2y$10$Btc9n4DU6.54Bkp/H4gSs.2e/0srAezrTNBn5IqanoEyL.z/l7f2.', 'ampig-kdt@corp.khi.co.jp', 'ampig-kdt/P/KHI', ''),
(10, 'april', 55, '$2y$10$/0v.h/H7.drCD0TkwJTBUekf8T5cV1.ctADoUBhhPJu33912Ne1O2', '$2y$10$FOf/NPvx4qbM4R.pHFaWm.AlOoq3mOh/zOKRjTDgOzmWchmymAaya', 'perez-kdt@corp.khi.co.jp', 'perez-kdt/P/KHI', ''),
(11, 'czar', 61, '$2y$10$orJjERYiAeGZae9.bppSF.10nfWKtQ55iMfAxLsyDkQ2Nf8qaGvO2', '$2y$10$aFqxSNrroL1jNh2bfo7y8uYN3gKA2Nn442f4i14WZlrSejlZPQDoG', 'balisbis-kdt@corp.khi.co.jp', 'balisbis-kdt/P/KHI', ''),
(12, 'anne', 101, '$2y$10$q9WwhAeZAZCKFVGYqvswnuk7VITqYyrCyg6Vm3Ds.Iu5l.fxhsU9y', 'kdtpass', 'soriano-kdt@corp.khi.co.jp', 'soriano-kdt/P/KHI', ''),
(13, 'lou', 104, '$2y$10$0fwYwLaT495rUUgJ/AWU5uM4PJxV6aonzN.3BwauIOR/fcaNC8Ewq', '$2y$10$Va03p1srEaHeQeWZa7/Tw.0iIIgIyKQeq8t3M1zNUAF5jFBX6i2K2', 'veloso-kdt@corp.khi.co.jp', 'veloso-kdt/P/KHI', ''),
(14, 'etuc', 107, '$2y$10$mXlEDCunKIT05UdWUBvyrur8ADgFHtuWvZ55Vvu04prRoWnmYrk0W', '$2y$10$Sm3yHXM51Q9jssYWRm26aue/b71Kh9c/sX7W.urRJ9auRE1SzOtzW', 'diaz-kdt@corp.khi.co.jp', 'diaz-kdt/P/KHI', ''),
(15, 'mae', 117, '$2y$10$OTqQTnVtyjrYXsgAgh1qru3Agh/wqmXodHrZivOt7cRYQTM.qppNu', '$2y$10$M3.YY.OiOHFfK5FcUfkA6eQMDvnszMI.JuKT2BdPxhvX9aomzMlea', 'vitalicio-kdt@corp.khi.co.jp', 'vitalicio-kdt/P/KHI', ''),
(16, 'arlene', 121, '$2y$10$RpW.nAqJIta/OUBHlGLWluxZQ4ocQdySLtEUGgLeaRYDKF0hMU9b.', 'kdtpass', 'magno-kdt@corp.khi.co.jp', 'magno-kdt/P/KHI', ''),
(17, 'brix', 134, '$2y$10$bSxDx4sOaPj7CiKYSs9Ik.iMO4Nx4UAurLHKoC0CumziKXq5QmURi', '$2y$10$0xSJLyZQWPlFsm4f2BJo0enq4ZgMgeStEvDrTbddf1avT9MMUkj7a', 'becina-kdt@corp.khi.co.jp', 'becina-kdt/P/KHI', ''),
(18, 'ryan', 145, '$2y$10$r47EiEMirz5FE/lIZ8i0muObM395nBsEMljgWsvoaUe10T7E9lPKe', 'kdtpass', 'baradas-kdt@corp.khi.co.jp', 'baradas-kdt/P/KHI', ''),
(19, 'ramir', 158, '$2y$10$rbDBjeulw0eDS5ngNWWKAOpB9HibAbsAuJOJsIHpqkDD1n2QZFUM6', 'kdtpass', 'valdez-kdt@corp.khi.co.jp', 'valdez-kdt/P/KHI', ''),
(20, 'maine', 172, '$2y$10$/ph2INqNjpQDhdkjBkMmQO4mYLvOFYBl8UItuEKHaDJSXDyftofXe', '$2y$10$vDhaX8UILOieFwQMgEOvrOoWQCnU6aWcDsAX3QS4CvRz7pzAKyPPu', 'marasigan-kdt@corp.khi.co.jp', 'marasigan-kdt/P/KHI', ''),
(21, 'ice', 173, '$2y$10$QQFBKK/FI0bqdZnMFzFlm.wvfJS6/Xq5HMh/sjYb7UOMMHFBs2oA2', '$2y$10$VnjyubVOE78VssBlFhgvmOkTrzIwzrfL4WyZTR6O0IpmnjxOoqzvW', 'aguilar-kdt@corp.khi.co.jp', 'aguilar-kdt/P/KHI', ''),
(22, 'roel', 174, '$2y$10$PsBVKrwTNMcomRPi9vmCquBrD4VD6.k5DXydj8oCkRdU57kKMfIRG', '$2y$10$zAm50N5/8btPC8/e0YCKpe7xvWulxrd.OWKoX1QaLEJKfwgj5kl36', 'apostol-kdt@corp.khi.co.jp', 'apostol-kdt/P/KHI', ''),
(23, 'ryanm', 185, '$2y$10$8hUMzZqWN9JCI8olVYIb7OxGWIoLgqzcc9hKYLIeJ2h/2HAaLseZq', '$2y$10$oRwc47srGkM/9ZLWOUi1n.Q75lqUJVKm/PyFH31bOn1EfftsDM.l.', 'dejesus-kdt@corp.khi.co.jp', 'dejesus-kdt/P/KHI', ''),
(24, 'max', 194, '$2y$10$SPn4atFX0t76q3AqcOP8A.HLmfSZ8UrI/JsLAjXBhthxh3MPjgirW', '$2y$10$1o9UBtxrkku0tN9FeMH85uTHM8xY0FZV7jhkh2.1muh/42J8f6ZoC', 'castuera-kdt@corp.khi.co.jp', 'castuera-kdt/P/KHI', ''),
(25, 'ernesto', 209, '$2y$10$tzbhVSyIqh4AWm0DlJr3Reb7XoB4MGPyaWT3H3/Onnfy9QITd.bzu', '$2y$10$mFVMfg11CaGxYqbCYqQa2Op40D3VS0CAhnAyiKpCiNkro8aOH33My', 'leal-kdt@corp.khi.co.jp', 'leal-kdt/P/KHI', ''),
(26, 'edmon', 212, '$2y$10$D93VwlT7e.nvZWZhXErZ1OByWdStCDS4STSoUMOdfPtgC9r/sCPCm', '$2y$10$S0QezSwM1ZCFVYyrUQFImeTUURjg.KjjpQg8ZO0/9WHQsDyDaaGaW', 'lazaro-kdt@corp.khi.co.jp', 'lazaro-kdt/P/KHI', ''),
(27, 'michaelp', 215, '$2y$10$xUsIEmj.GNEaLaQS8yN/MuyPbVoVKbUmBbigg0E.hS7ewCIB/hOPO', '$2y$10$M.Sv6iSUvhuLousBs6zfD.JTjDXZOn23n6y0BBYPpHRwLkMeNPOcm', 'palmones-kdt@corp.khi.co.jp', 'palmones-kdt/P/KHI', ''),
(28, 'gerard', 221, '$2y$10$UCUoaF8Qv.WBHG3ddQGRWeuC7pimudmzmGKdRrpqyUUxNFsucu48.', 'kdtpass', 'camato-kdt@corp.khi.co.jp', 'camato-kdt/P/KHI', ''),
(29, 'bles', 224, '$2y$10$M4QsYnvw8uqD/YGh5SfV4uB/SQIe5DVjNUK7ynqaXKD1UhBIK7N0e', '$2y$10$2JP98n6B2Jzf2SVexGLtPeycFddxnQxNcRn4wUmmB8TOQ2D6KPw92', 'desoloc-kdt@corp.khi.co.jp', 'desoloc-kdt/P/KHI', ''),
(30, 'jeffrey', 222, '$2y$10$8Lg5wnFOJK2kl0nJjl9a9u700eIc6DuLHycIVBRocPwG/UHbGg2uu', '$2y$10$Sh8eJZGqmat3dIxrTAx4JOKU62lBSChHtttMKvUeEqoYBOv6jQmni', 'beltran-kdt@corp.khi.co.jp', 'beltran-kdt/P/KHI', ''),
(31, 'jobert', 223, '$2y$10$Zdv8nG9LDL26bxcyzm.Svupidj5r0bKlz/Ri13.t/FD/LjL0vJ252', '$2y$10$f3oKZOc4Wijutf.zRbgc2OJst.fslbQb9sR.Sy4xerrCFEoeosi1C', 'pahel-kdt@corp.khi.co.jp', 'pahel-kdt/P/KHI', ''),
(32, 'martee', 226, '$2y$10$4bTIyy0TM3XzEwfnDmgTOeeAzK/gRxLWGGuXg4MlvTJao6Ot0NinS', '$2y$10$TuAwhSYHeq3bIzKtiY7cJumBpKVDsdwsk70mDFLm386BLloqplcee', 'gulapa-kdt@corp.khi.co.jp', 'gulapa-kdt/P/KHI', ''),
(33, 'mark', 230, '$2y$10$u2ornZ6cS4kZAx2lRiKdP.7KLxwK8FECANYU5XCUig5wGhCwivuJq', '$2y$10$icFdY3oYFOjlu1YJO64FEerfLomyTuBnrCSx8WuMmG7qjHgPLBFw6', 'oliveros-kdt@corp.khi.co.jp', 'oliveros-kdt/P/KHI', ''),
(34, 'macalalad', 296, '$2y$10$yrdfDsnZxuLEsJG1J/gt0.hSL0R1tr2ub72DlHCxL6f4TiEuJ8Jpq', '$2y$10$VgiWUExoScLuz2BqJ0BuuOSM5m9D0ToRHdwsQvrZe22xUfFLLC3oW', 'macalalad-kdt@corp.khi.co.jp', 'macalalad-kdt/P/KHI', ''),
(35, 'christian', 240, '$2y$10$8jzPps8DANPbc.wt81DMfuYIilIOENGymTVPZBUVJ/wFj7pnl2mym', '$2y$10$NR.W2eA.0tYcZuhi4dJifeG2dE9lVobFTQKEht5SZRKpShpI3zjTC', 'miranda-kdt@corp.khi.co.jp', 'miranda-kdt/P/KHI', ''),
(36, 'sheena', 243, '$2y$10$LgQPsYyh9Vdyr5xiZ2ZCue/qbhAZ.xbXqjGiTdf6Z2KoiGt5ckhpm', 'kdtpass', 'serdina-kdt@corp.khi.co.jp', 'serdina-kdt/P/KHI', ''),
(37, 'rex-al', 252, '$2y$10$oDH75Fy9QmbQJrZYfscVquSUdHlrgcvfdnluL41l7hNZ8JvQVIpG6', '$2y$10$6bQvZ.u5oLf8YbjjgyoiDeDhextRTGmA1L7dR8buk8lNZuWWM5/Ii', 'araneta-kdt@corp.khi.co.jp', 'araneta-kdt/P/KHI', ''),
(38, 'cheng', 256, '$2y$10$ty1ZBLeL8IfFABda8elbWOjs8PI5lQVPahtFmfNo9HatE0ohO9LZe', '$2y$10$KEIacCK9zFGlBO.RJiXFLuWZ6lTUWq2ABSGvs4KjdaFz8thArISTO', 'canalda-kdt@corp.khi.co.jp', 'canalda-kdt/P/KHI', ''),
(39, 'abel', 257, '$2y$10$GuY5oJ9GBrmfl9daqf./NekiPXaMj.jYwj7xDtasNrGiXPdWPsNra', '$2y$10$woY8DHf1kABLs9eeYiNF8O1PhlvAgCJWKRWhe1Y3RkkSx13TMvIVi', 'onod-kdt@corp.khi.co.jp', 'onod-kdt/P/KHI', ''),
(40, 'rey', 259, '$2y$10$2BTaJJWF/TxEQyKzV8Zp/uhk8GZ73bkQHNhNEgElp./FzPW6hr50.', '$2y$10$5Oyrn3KWsYVc6jk/515EX.Alxow/n25rYTphLTI2Xo7tAm34SoaRO', 'lucena-kdt@corp.khi.co.jp', 'lucena-kdt/P/KHI', ''),
(41, 'rv', 260, '$2y$10$jYtZ/RlSENEuTr61BbSqi.7DWFQRnzszf.uKj9m49pcEUDztAlrHG', '$2y$10$keGfmyUAQilIiDhnDf1Te.o7zaXA1ghljGLWDuHVKPhYrGKfir1jq', 'verano-kdt@corp.khi.co.jp', 'verano-kdt/P/KHI', ''),
(42, 'amor', 261, '$2y$10$iXs9RhxAr9MAnVh8wPr7KuStqx.oU0B.kAang0JsBQ3ZKKAXLrqN6', '$2y$10$6Lub/C0jajNtXJNKNt.HquYHgudJo6d0jZ7umZLQcTj40W26q1jFq', 'villamor-kdt@corp.khi.co.jp', 'villamor-kdt/P/KHI', ''),
(43, 'cantara', 262, '$2y$10$E/qmqR8MbOuWW1PnWpGMuO5EigGJK4BREJOgWyjxnnyTeJFCiQ/26', '$2y$10$PkBF9vwhzLqLlri7CJIyhe0ilANWRUBTgNG/U7yuqD6nTX9mrX.xm', 'cantara-kdt@corp.khi.co.jp', 'cantara-kdt/P/KHI', ''),
(44, 'henry', 263, '$2y$10$Uy2Gqwwif1z6tX471uSMKO6eJ26PGv1lA1Rb3D8kkldNV3zjPG.cG', '$2y$10$720KXP7s2RX8AWqvtEKWsOi50p.4yn0rG7wc3/PEivoGxCXOGS4u.', 'pascua-kdt@corp.khi.co.jp', 'pascua-kdt/P/KHI', ''),
(45, 'louis', 264, '$2y$10$ZxzRUG/vubP0axFQyIo5S.ctcCAEmnwuVi9vrf/IHiKuV8P00S9LG', '$2y$10$KNhH6gF2vOEHZNw6hV.PTOgaytCcGNywbaAAa80Q.emHkWd3WY5li', 'cular-kdt@corp.khi.co.jp', 'cular-kdt/P/KHI', ''),
(46, 'sese', 238, '$2y$10$mUb7AKuiCc.lTK/YPCmkquQbhGHEp3L3k6W/CpFdljGje3GIOjoUq', 'kdtpass', 'sese-kdt@corp.khi.co.jp', 'sese-kdt/P/KHI', ''),
(47, 'sandoval', 268, '$2y$10$6uHW4KFLMaTUtwvUoWKPe.jz3ACIXU8xcBSJm3Rx2XJ3FnpdIyAO2', 'kdtpass', 'sandoval-kdt@corp.khi.co.jp', 'sandoval-kdt/P/KHI', ''),
(48, 'carlo', 270, '$2y$10$Wk6QrIM9ktQFgg56vp2q7e7lafRraZzBcr4eGdXAsyB0tq0Lo4hku', '$2y$10$YcrXT3XvryzxqHCMHkxGB.9V5kq0gNuWMWCGYtFKnxVUU34x5n3C6', 'caringal-kdt@corp.khi.co.jp', 'caringal-kdt/P/KHI', ''),
(49, 'vince', 272, '$2y$10$okj7kAA6XhAfYtCgWpjQX.xglQGGNfUAAQGomTwzS1obEMDplq8.W', 'kdtpass', 'caveiro-kdt@corp.khi.co.jp', 'caveiro-kdt/P/KHI', ''),
(50, 'lpanopio', 279, '$2y$10$bM7eiHJeBPvYllNtVgIwAeAhFx.Ei11ippEnHJMFOJjSs52qCkf7i', '$2y$10$PzWew.rAzN5GSP.V4mn/PODEcieHnv6QzGbQt/Diahdz92jTlSzjC', 'panopio-kdt@corp.khi.co.jp', 'panopio-kdt/P/KHI', ''),
(51, 'cura', 281, '$2y$10$kMAPyqFMJg3B8ONzwHLmAu/O7j9Dw1isaoPoYGj8Xtv904whJoTMa', '$2y$10$uDCfCpxsEAvNto4VTMiMReHZhul4AsWF2SxtNCtde0sktXEitQb8i', 'cura-kdt@corp.khi.co.jp', 'cura-kdt/P/KHI', ''),
(52, 'adami', 283, '$2y$10$Uyvcup3X2HQVixsB.lyXTur26Y2IxtynhyX1fmWYwkphyKaIMQ/la', 'kdtpass', 'adami-kdt@corp.khi.co.jp', 'adami-kdt/P/KHI', ''),
(53, 'james', 284, '$2y$10$nA87JjGDJOv/NoiMhKMzQuF9wPRPq4YI1jRjzwf7g9S/S6/5YnOqe', '$2y$10$df2fjiJdh.VkfD3/ed2IFe.7Mxwj1seOlVytLdaRrGacll.6So3Aa', 'cidro-kdt@corp.khi.co.jp', 'cidro-kdt/P/KHI', ''),
(54, 'jhon', 288, '$2y$10$AKO7yLK.C9e4caQX/cz.VeLVx42lvH53P51/jQiCU6lrXIFf0wSp6', '$2y$10$PHqgeErIdFXqrnAlGtwc7elMnRYAJIB5OTa1IQvvdLHY4MioYDfpK', 'godoy-kdt@corp.khi.co.jp', 'godoy-kdt/P/KHI', ''),
(55, 'joma', 290, '$2y$10$8tl1W4VTQPpPPUHrp81UOOLB3/DGxTprPtzWMyOC9dvWReuKiuGvS', '$2y$10$.GHstM2/1kcG4/GnLbcVIefdlr66sio9siqzHW0m8tg/UpkSdUoAu', 'ariap-kdt@corp.khi.co.jp', 'ariap-kdt/P/KHI', ''),
(56, 'rowel', 291, '$2y$10$lhM2.R0x9U2KTDOFotaoSu5bkszI5Ei39fwH9s4ELro.xqRCZzHiq', '$2y$10$aXYjfupuSYt6.6VQ.R6jfuat2xXOVG4Yi/.Fz2vLGgLw203ScT1PK', 'llosala-kdt@corp.khi.co.jp', 'llosala-kdt/P/KHI', ''),
(57, 'jasper', 293, '$2y$10$NQMj2guLL7M7FZakAcXoyubxLV9HKseuY6Jzo2WrRX.jZODfZGGBu', '$2y$10$OefLSL4UI.ZCMEePXRGoz.UipyNoPhVNWXka/Co0ls1v64CreSG2.', 'dimaapi-kdt@corp.khi.co.jp', 'dimaapi-kdt/P/KHI', ''),
(58, 'moreno', 295, '$2y$10$Eo8bPerWZJrQh1pHHQW4Ie051n3Av6KcifH0vAxWmKoU8GtesFQza', '$2y$10$rNsHsEuB9S.PdX7Fy2svluJVdsJ6ZuSIS.kb0x15vMLCjNofBHNyy', 'moreno-kdt@corp.khi.co.jp', 'moreno-kdt/P/KHI', ''),
(59, 'amie', 265, '$2y$10$jl7wv1.zv.V08TC2UuGMv.PEh9EweeJDxjSgepf0JxRfZQT1UPOHG', '$2y$10$4xGVOGUce7a2.SC5ZFcidOL2hbfW6hAR6WRP86eQjnrPIvxr7aHLm', 'nodalo-kdt@corp.khi.co.jp', 'nodalo-kdt/P/KHI', ''),
(60, 'bryan', 299, '$2y$10$Te3gyvNQmcetEcXvulwkROMAfIks5ge/dkGkO9rdDPjdLojRhBJ0y', '$2y$10$GJJMqSgHSXrQDaZEtzOnN.L4JOXrwd8e70spKX8dnQnalOxOq8gPe', 'cano-kdt@corp.khi.co.jp', 'cano-kdt/P/KHI', ''),
(61, 'joshua', 301, '$2y$10$lVtwGksAI3Q/CkykPKUWt.OhJ9flKvGD68SUxOJOFFx/gcAl/j6vm', 'kdtpass', 'lina-kdt@corp.khi.co.jp', 'lina-kdt/P/KHI', ''),
(62, 'sampaga', 302, '$2y$10$ITyH6K0f7TRc46JQbpXBouAh0v.tYYWP3WmCa/PQzVgPGzTfvu6eG', '$2y$10$/SuhhCckdEeAXq6zSV/BjuLuGbZQVWHtb0snUZDmFeTi3YP4egiQK', 'sampaga-kdt@corp.khi.co.jp', 'sampaga-kdt/P/KHI', ''),
(63, 'daisy', 304, '$2y$10$Ukv6jqFzNRemFEYWViYqjOvOFUwVVn80PkXamWYn.FrJmZQDxBjIS', 'kdtpass', 'mundo-kdt@corp.khi.co.jp', 'mundo-kdt/P/KHI', ''),
(64, 'roderick', 305, '$2y$10$deRQYdncM5QiARP5DzdjLe/Vy4DKp5Q/ATF26wwD.BCK4yAuFoM4K', 'kdtpass', 'escueta-kdt@corp.khi.co.jp', 'escueta-kdt/P/KHI', ''),
(65, 'kervin', 306, '$2y$10$1sdAyor/XskpZtAiIsQglus4iEztgaVrRifLNE8SP2uy3T2MYqvFW', '$2y$10$9qOhXnM9jZv7.0NogMqo.eBLfFdP8E8fhSRwmSUs0kZ1eGW/OpWqu', 'belen-kdt@corp.khi.co.jp', 'belen-kdt/P/KHI', ''),
(66, 'vec', 307, '$2y$10$nPRKS.Q.RHqkKO3KQD1.a.SwPRJ9YA6lIrirLP74uvuZXExibF.Uq', '$2y$10$03tQQIZQ60hOMdYKmOgAfOTCqocDkdTSM1Sy2lXXAzXiivEE83zXm', 'mendoza-kdt@corp.khi.co.jp', 'mendoza-kdt/P/KHI', ''),
(67, 'tommy', 310, '$2y$10$SoqQDIg9UZSO8ZtL9AH67eylR9dzbDFpQcp5ZFGJFB1iK7dSWsqjK', '$2y$10$/BhGEpry0ZTEFzGbxhlhLeBBY9ucjBk3HBkfbH6EAptA1FFtmMBe.', 'tumaob-kdt@corp.khi.co.jp', 'tumaob-kdt/P/KHI', ''),
(68, 'jorge', 311, '$2y$10$H3FlM.iVcSoOQNChjYDUv.Ujn6mVj7uS78khTZMmzAlF2zC/Snr26', '$2y$10$CL2/G3.AbB2//n44pqRVwecJ4yGLd/2xj3wrcnHdoK0cuJweLPGr6', 'penetrante-kdt@corp.khi.co.jp', 'penetrante-kdt/P/KHI', ''),
(69, 'adel', 312, '$2y$10$kItbyJcgnbYUjEgTNRTCduiWgNWnuVbESro5Zee9hy7XywvoVg85W', '$2y$10$dYJB4Sg76uVK8UsZ.mhZQeadKVObMCkWYOgvcizq1lfpv6zBcBmjK', 'lucas-kdt@corp.khi.co.jp', 'lucas-kdt/P/KHI', ''),
(70, 'albert', 313, '$2y$10$Bba84tf0yFxOnkiKBnZdo.H5w5UPNo11XHJ4sElITeIFse2Ftf/pO', '$2y$10$ENpOPlGxft7q9lPIYcG1seFB8vMFUE5ZGtW5UDahx2CwpwcNm45cO', 'agustines-kdt@corp.khi.co.jp', 'agustines-kdt/P/KHI', ''),
(71, 'dickenson', 314, '$2y$10$FyJWs0QiyGwUIZvTA11oce3DeMRLBxaV3WafoeWb1Quwptt3stK6S', '$2y$10$YPyOsUrlwauGagzwe/Sx3eJ8tizCPvAT1R/om1n3kNyKRlbsf1k7G', 'sangalang_d-kdt@corp.khi.co.jp', 'sangalang_d-kdt/P/KHI', ''),
(72, 'cj', 316, '$2y$10$aouUuWUfJCm5F46d6k5LUOms4/FwL6uOmTjkPOHbBQ5hddQnT6YqS', '$2y$10$0V00TrBhGUaSkTZa0OO8sOp3ZU3w6Zb/CB6jqUrkPzEgqnGFbWq9K', 'bautista-kdt@corp.khi.co.jp', 'bautista-kdt/P/KHI', ''),
(73, 'jeckzay', 320, '$2y$10$SCclidfkRR3UyyHsA7tqwOZyAJDc.gem.oPN4LI7PpUlUoxk3bbju', 'kdtpass', 'escueta_j-kdt@corp.khi.co.jp', 'escueta_j-kdt/P/KHI', ''),
(74, 'charm', 321, '$2y$10$FObfNNtJ/NetIlzm6Hb3ROxQJ1232z3tJEqlb7s6cBqe/rx4itqVi', 'kdtpass', 'bigtas-kdt@corp.khi.co.jp', 'bigtas-kdt/P/KHI', ''),
(75, 'ester', 322, '$2y$10$bQf0KuhdcrqWddRXeCXZM.15.838PR/JeC7gjK1f5r7appxDD3/MC', '$2y$10$wBYoLtqHHlHAzh/KGWcwTeSJ0L3ZK0MKj9pNkLrAD2XoqeI6DLiN2', 'delarosa-kdt@corp.khi.co.jp', 'delarosa-kdt/P/KHI', ''),
(76, 'vhin', 323, '$2y$10$qXqQNpcnMn44HoOcOGv4G.snzWep6hqjVmcd43Ta7H/ywt7lCprLe', '$2y$10$dvDs/rQVK8KjCVQ6YbOpV.jrVWDOEx1n4vHQoDQVzCLn5BV185M/.', 'borlagon-kdt@corp.khi.co.jp', 'borlagon-kdt/P/KHI', ''),
(77, 'nomer', 328, '$2y$10$NNxh0Xkd5tUmyOgAzMJxh.G7y73ZwxLeAGmXM6Yt5kr/IsSljWTTi', '$2y$10$PXhoqcliR8VKgNs8VbfFreGUslWYnC3nVJTPMRkcdbO/nX2zqt4gG', 'calleja-kdt@corp.khi.co.jp', 'calleja-kdt/P/KHI', ''),
(78, 'je', 329, '$2y$10$jeW6KoFsWKO/GJEMVf5BzOeBVtohgyZh0QP21R7/XTriB9ARZYwaS', '$2y$10$Xm8rI5.UOVpIkfnhZimR5u9Ox.Kqh4OJWRibjImpNaNz2AIPIqQnO', 'marqueses_j-kdt@corp.khi.co.jp', 'marqueses_j-kdt/P/KHI', ''),
(79, 'bert', 330, '$2y$10$e.sdShEPOre0TEP64ZoZ8es63oQU1OuejlL6jjXRZLnZtFf0cXTAO', '$2y$10$ONO2PdO4YFus/b2h5K40gOR7lOReWa7jdDgt.dHXQXZfToioCRa2C', 'omiz-kdt@corp.khi.co.jp', 'omiz-kdt/P/KHI', ''),
(80, 'chrisdegz', 332, '$2y$10$MRqfMpHhjmxrdvNoW/fz1uPnR5nxEa.8QB6BLJvEWyIybrtRnBGBq', 'kdtpass', 'deguzman-kdt@corp.khi.co.jp', 'deguzman-kdt/P/KHI', ''),
(81, 'kel', 333, '$2y$10$1uTaygubbuFTkSqwJHF0Qu1tVHS5yPcoN4mLQEtES3ecautC7sVSq', '$2y$10$eb9VS9.ymDdeOshzB7/JweY6doZVhpMf5HLxFuop8eRKEZWG7vHIC', 'mataum-kdt@corp.khi.co.jp', 'mataum-kdt/P/KHI', ''),
(82, 'jhun', 334, '$2y$10$q7LYqz.M0BXeo6goltos.OqJEhzAVHpeW9wsmNi.6Jg1qfDryLXkS', '$2y$10$3wAUpLAlW3XVfkP7L1mBcOYnKaOW02ac7MwaXZ5VCdenN2EkF6oEi', 'miranda_j-kdt@corp.khi.co.jp', 'miranda_j-kdt/P/KHI', ''),
(83, 'aljohn', 335, '$2y$10$cfTHGmO9T2AYdsGfk.INjeUmcD61QVcX5T0kem7W8l.RLjpU9AopC', '$2y$10$4qcjbDXBeTVWlbASnoGfJOCNoxb15238uEXPYH14RnYI7Qf0Yt0oy', 'ballon-kdt@corp.khi.co.jp', 'ballon-kdt/P/KHI', ''),
(84, 'ross', 338, '$2y$10$V1vzIYqggVIWZWA68M9N2.Ee0Nw1bWBU4uTc0wbrQdwfR62/Bwhre', '$2y$10$U53wB5ObJUGNk9Q9Rlk6b.6E7NpK5OWojKMumjCQBA8e5.G2N3F2S', 'bulan-kdt@corp.khi.co.jp', 'bulan-kdt/P/KHI', ''),
(85, 'em', 344, '$2y$10$0Zzt5l8QpS/snAFJbaewUeTmOhBwy5IYl2SDrRA42tEevO10r2J1G', '$2y$10$1.cbpmbHZWlT4qlFZMj/..AJUQb2pQo0xNUOyPykdGMdYS.p/Ymkm', 'patron-kdt@corp.khi.co.jp', 'patron-kdt/P/KHI', ''),
(86, 'rocaunga', 345, '$2y$10$0TYIQPrOlKW0R1IByOeLxu.HqK84rVuCStRBX6PHjVjLUFwdL1Ala', '$2y$10$jLMh4aIoVKiP37poeBCUl.VXYv5Joz8q8yh191doK.HMFh0mGqS4C', 'caunga-kdt@corp.khi.co.jp', 'caunga-kdt/P/KHI', ''),
(87, 'yhelle', 346, '$2y$10$.2gMcwt9m99ZRm58cKss6OEp7RaYBxTJNU8BVc5piMWHpxOLYH3jK', '$2y$10$Ch9.AtVc5NhDuKSBWwOZrONJUbhoELrkfnr3COuS1SWziFRanedPG', 'mirabel-kdt@corp.khi.co.jp', 'mirabel-kdt/P/KHI', ''),
(88, 'jltobias', 348, '$2y$10$V9AGvhRMF.14olKB0NvlruxHGC.KhB7o1HF8K/tmTrYCLJP8.3lk6', '$2y$10$WDIF/2xvi.BP2shfZWTjwOEwC.plk0FqBmTMLMFLsfvDRizUzcmHO', 'tobias-kdt@corp.khi.co.jp', 'tobias-kdt/P/KHI', ''),
(89, 'josephcc', 350, '$2y$10$LCMk1PWgYFYc45PJEQo78uIIOSRjvxMttBTUcCFMM0N9uf7TC2bK2', 'kdtpass', 'cajes-kdt@corp.khi.co.jp', 'cajes-kdt/P/KHI', ''),
(90, 'johndavid', 352, '$2y$10$FghmrjZeIbVpHDyEN8dWy.ks6ChQK5h/GVVkEiGqnFA2TotQJh59y', '$2y$10$MFCBJ9IzBX0Sx1zqzw72Ruj22aSjUuKrs065NXAl47wbnUigi.jRq', 'ducay-kdt@corp.khi.co.jp', 'ducay-kdt/P/KHI', ''),
(91, 'raffy', 353, '$2y$10$c85z7A2wCpfk7v.fSQ4eIONbdOr7vWACSkkoyWc.cbnlfR3RLtL0i', '$2y$10$hm4kNEtY.erlVrgBmzJvnOVQ3bgI1e84YL55jJKSOanMATrN9.6XS', 'torio-kdt@corp.khi.co.jp', 'torio-kdt/P/KHI', ''),
(92, 'jommuel', 355, '$2y$10$6lyN94h9Wt0KuTcz9IKJS.Y3H4UO3Mr7QA8C21cd79BAGIcux89se', '$2y$10$Cm3N5qF3erJs37koBtBL8OiDpl/mq9//3EtZdpGlW.TwgbOTjrZF2', 'dejesus_j-kdt@corp.khi.co.jp', 'dejesus_j-kdt/P/KHI', ''),
(93, 'lian', 356, '$2y$10$jMLuBrsrStr4XpLQCEWbCeeUMK/YUwrgHcUS2SR0mOJpL8V6bMvBG', '$2y$10$68dUgAQpxZGC/GLVlpBFouftMjnTCDXWfy0j.VGkN2rITAXuuy0b6', 'cabradilla-kdt@corp.khi.co.jp', 'cabradilla-kdt/P/KHI', ''),
(94, 'jomari', 357, '$2y$10$dD7ROtZhqlQ.40sw2HIMjOC/gpZHe2mewx4PLEJW8KMANOs.zrZBi', '$2y$10$V51He7NRc93e7vajaeXhau5/Lij5Hh1xBT9zQ6xZoRVAT9sy3xBsW', 'sanao-kdt@corp.khi.co.jp', 'sanao-kdt/P/KHI', ''),
(95, 'xanxane', 358, '$2y$10$gdtdAbjwiytQwBpMdWers.Qc57lM9AKHsG/KjQkCh81HyjvUDIT7O', '$2y$10$EVqKcRBTfzrWgWrYALMgAu6kPouXsfKw1QPbQ2nJUQJuQJqir2NR2', 'velez-kdt@corp.khi.co.jp', 'velez-kdt/P/KHI', ''),
(96, 'kimbrian', 364, '$2y$10$40Nv21AO2ghycmdh0MOHN.FSEqtc56rMg42R77Z.DZo4.Fxka9bQ6', 'kdtpass', 'bitang-kdt@corp.khi.co.jp', 'bitang-kdt/P/KHI', ''),
(97, 'lara', 365, '$2y$10$.GV7qAnyCPtg36tGFQydgeGce3qrAduhytaQaN.BFR7eGRnfqOaky', 'kdtpass', 'dimaculangan-kdt@corp.khi.co.jp', 'dimaculangan-kdt/P/KHI', ''),
(98, 'marci', 367, '$2y$10$.XRA2eRQektNEheNrpg7R.Pfar4MiGNbIQEbbfpRE4p8mRdO/WxhG', '$2y$10$JhG7y.FtC8o8ANwdm9l6Eeiqlz0BE13APJqdLwQbVJFFclAPz/zzS', 'mendoza_m-kdt@corp.khi.co.jp', 'mendoza_m-kdt/P/KHI', ''),
(99, 'candy', 370, '$2y$10$2UKRqJZGNjiAkMOc/doeUewm3Fzb1AqAXiutx9I5DN2Z8yImj2fUm', '$2y$10$EwSlcob7pteA7/C0jPUEeeaJuwXw/d/IMsaQqu4n92SD2BmXoZywS', 'nopra-kdt@corp.khi.co.jp', 'nopra-kdt/P/KHI', ''),
(100, 'ysay', 371, '$2y$10$rgJRZwUm1XVmHg3cV45IJus8rgfuusINI5lXLDnt74pWF9R8MVCs6', '$2y$10$4XRyqd3OHIJ/RWcrfL8ys.sH3v5LyaTe2EPz1zDj32RKLw6NUAoQG', 'cordova-kdt@corp.khi.co.jp', 'cordova-kdt/P/KHI', ''),
(101, 'gerald', 372, '$2y$10$BKgbcOU/Siga.RuGWb0c8.N.Yf59uy8YrXkxIqSUu.8lRcAsYdsX2', '$2y$10$wvrdW696UT3MXfGQa8dW8eLb1E.KYlSP0HbsP.kuYcyLFUbvYyrfW', 'frane-kdt@corp.khi.co.jp', 'frane-kdt/P/KHI', ''),
(102, 'bong', 373, '$2y$10$sStpMwe2xearhsX.pJp4buXlikJ4yo82OdhCnT50/JykcT11Pkkxm', '$2y$10$ZJRMjFWfcMe1Zi8MS0t3z.0znQsiL16DjJXuyY5J3AkQJgaW0GIXG', 'sabarillo-kdt@corp.khi.co.jp', 'sabarillo-kdt/P/KHI', ''),
(103, 'domini', 374, '$2y$10$hq2dTAkO8u3RwBRyAObB8eq0WQutBA5gebLaF9fISTVIPE3GSyXSK', 'kdtpass', 'fortus-kdt@corp.khi.co.jp', 'fortus-kdt/P/KHI', ''),
(104, 'karenv', 376, '$2y$10$C934YhlosQ9LrqQsOFd2fe2KF7yx3UDnAjeQ4IR9Xy0gwOcym6Q9W', '$2y$10$L7gk.EBr42kmxYcNmxRHduFlHQRLtmz9c1.3N4XQHIiTRsoRxeKc.', 'vallestero-kdt@corp.khi.co.jp', 'vallestero-kdt/P/KHI', ''),
(105, 'gibo', 377, '$2y$10$a499X/hjf2U5RRVemDJqUe/YdhBjmVd9plLb91w0jtjExfC7I2aUS', 'kdtpass', 'guico-kdt@corp.khi.co.jp', 'guico-kdt/P/KHI', ''),
(106, 'jhen', 378, '$2y$10$ENp6YGqBwQy.cR53RI4R2.hXvMPwfWKCxuJsGM6d4OpieuNky.NIi', 'kdtpass', 'reyes_j-kdt@corp.khi.co.jp', 'reyes_j-kdt/P/KHI', ''),
(107, 'gelo', 381, '$2y$10$RQYBI4MnTrJIezhdogoUxOkIUU/MgEJNHbCSBnTrPE4/KtF9KC7za', '$2y$10$iX4cOnsesDwFC9gJ0fcA2.66NSx2sMfo6gBn3kDOJJADMW2EhH6oW', 'flores_a-kdt@corp.khi.co.jp', 'flores_a-kdt/P/KHI', ''),
(108, 'arvin', 382, '$2y$10$laMCD0qHgj34cAtIFls1NOg5o9XHsU5V.3dXAbF07XEN9fa/O6PQa', '$2y$10$YdQ/d0fjGCTzeCynFx6QNe7pECShn4sWKkgj8xF1oG3mQ/Moy1f86', 'marquez-kdt@corp.khi.co.jp', 'marquez-kdt/P/KHI', ''),
(109, 'bellenabi', 383, '$2y$10$qv74gCC39ZPXyDfxssIGyejdvHGSuPbBt2RCJhqYQ4C0nnslJl3E2', '$2y$10$cvEKBSiQYcEKLpDY82JpdOXDYpp8EiKkEVnGVH1pzP9WAY0s5NWrC', 'bellen-kdt@corp.khi.co.jp', 'bellen-kdt/P/KHI', ''),
(110, 'al', 384, '$2y$10$xtiZzhF21nw8ulrL50cOtetgr7scm15OHHUW2QaU.CYRFZ9L.4Rzy', 'kdtpass', 'gallardo-kdt@corp.khi.co.jp', 'gallardo-kdt/P/KHI', ''),
(111, 'mia', 385, '$2y$10$uXqk3lEDWGtxz4sCMyb96uOdz8.PxAh0VKNNWO5hA4tGvkytocVHG', '$2y$10$jYDPS38ntWjS4azWsGCvY.vWJePEX/.VMnrXyXoYSSN/rTokSB7tS', 'perez_j-kdt@corp.khi.co.jp', 'perez_j-kdt/P/KHI', ''),
(112, 'dennistan', 386, '$2y$10$fJQdzlS.qoTkRcIqyzDcUe1PWTVGakjmTJxVjBs/21GJnx/JLqg5m', 'kdtpass', 'tan_d-kdt@corp.khi.co.jp', 'tan_d-kdt/P/KHI', ''),
(113, 'rbalgoma', 387, '$2y$10$VimxyCqub4ogdkhFJ5X/4utktsyHObdX9IQK4UOZSOIqpFpJ8dld.', '$2y$10$fETKUhxF7TzpZw2pj7sM3eijYxI2F0lVKwYAlLlG1sbNNq1GSD4g2', 'balgoma-kdt@corp.khi.co.jp', 'balgoma-kdt/P/KHI', ''),
(114, 'bernico', 388, '$2y$10$bL6TH71l7KzkrPc1gdg9jefJxeyh89wCv5wPPr3LTQZqffXHsUvn2', 'kdtpass', 'gupit-kdt@corp.khi.co.jp', 'gupit-kdt/P/KHI', ''),
(115, 'nikkomiranda', 389, '$2y$10$fm3JAByWEMCELC9XW7/5d.6dEWMCwlaKMklL.6sIcTip8jJAvdZYO', '$2y$10$kwPEo5oe/jw3SCCMtCrzVeBdI3rL2N3rg.h2jueqGFs/FzCGL6rsS', 'miranda_n-kdt@corp.khi.co.jp', 'miranda_n-kdt/P/KHI', ''),
(116, 'cmgarcia', 390, '$2y$10$0QpCvEBsgsJaWE3W0.cxYeDFF7vO2Pza200zbCb2n3z4yB50NJ2i2', 'kdtpass', 'garcia_c-kdt@corp.khi.co.jp', 'garcia_c-kdt/P/KHI', ''),
(117, 'catherine', 391, '$2y$10$cPSUaTAMIiTLXCHIznaNpe87ZIgQkzTm2W.sznGfgCLeHhBLrp7fu', 'kdtpass', 'austria-kdt@corp.khi.co.jp', 'austria-kdt/P/KHI', ''),
(118, 'francis', 393, '$2y$10$vkgK.4BMRc0ZRJByEawow.ySoZ0Qo8EXhX7icf4fIGoq4LVIvqHDu', 'kdtpass', 'desotto-kdt@corp.khi.co.jp', 'desotto-kdt/P/KHI', ''),
(119, 'leah', 394, '$2y$10$StCdcbef6P9gIyG2CgCYveK95ZcJIVURegbzkxHmsRwGsZ7MoKCV.', 'kdtpass', 'banta-kdt@corp.khi.co.jp', 'banta-kdt/P/KHI', ''),
(120, 'gladys', 395, '$2y$10$oVqtLUcRqAWPrcd3EBOQxez2APOUKZECmprM/tkQ1o.GFBoyqaXKS', 'kdtpass', 'villanueva-kdt@corp.khi.co.jp', 'villanueva-kdt/P/KHI', ''),
(121, 'lacsa', 396, '$2y$10$ck2guAY5ygVH5Jx314d/7OWt3JKAmZvqLEXHtbLl1qOG6ZY7ZUBR6', 'kdtpass', 'lacsa-kdt@corp.khi.co.jp', 'lacsa-kdt/P/KHI', ''),
(122, 'ren', 397, '$2y$10$q8H1VCB8tgmYmkfVx..QheRaS1iBxfR.Dpk1b5KdkyA6RzSGjYCPq', 'kdtpass', 'cantos-kdt@corp.khi.co.jp', 'cantos-kdt/P/KHI', ''),
(123, 'mikilaureano', 401, '$2y$10$t6cJhrgyGXS0N9FrQ6CoMe0P0rXtcyW1omd1hDgxZw.p4MLV8l5iq', '$2y$10$hJSSZ5/MLiPX7HnaMd4qc.qZab4wrnyJIyP2.PGeg5B1LSQwBpvvm', 'laureano_m-kdt@corp.khi.co.jp', 'laureano_m-kdt/P/KHI', ''),
(124, 'marvz', 402, '$2y$10$wb4WGfQCXuUiD10NUurUGe23zHmC2n6WK4AYBFjLWY5hYFtxE6jDu', '$2y$10$FlN5Re4tFuOTXmSFUlWOpOdxFWNtDz.xeJA21aiop6mniGTb8Azg.', 'ornido-kdt@corp.khi.co.jp', 'ornido-kdt/P/KHI', ''),
(125, 'laarni', 403, '$2y$10$kz/vLULNVFrdOMQKBYfMGeWTSInJyQra0OXO9rmF2RiT4kss0w8HW', '$2y$10$oZq9a2QFnUoAlaSvMTCuPedx4ZUcyRXile3lpEaYA6bKWigBO2ppO', 'tumamao-kdt@corp.khi.co.jp', 'tumamao-kdt/P/KHI', ''),
(126, 'geneowen', 404, '$2y$10$Qm4ncA/MV1zfVE32UbliV.Dh5ekP89Ar5bjH0fcnr0PW3vZKNypri', '$2y$10$7sfBXpiAPKiA19gvwifV5.jm/ilbQYrgs9uyryYYGrON7TlQFvFkK', 'argente-kdt@corp.khi.co.jp', 'argente-kdt/P/KHI', ''),
(127, 'jep', 406, '$2y$10$QLLSyag1it7XA9hcOFz5z.MMnytSNGyudpLL.wgeZTS8OB6tHKDwi', '$2y$10$ZioBdJgpfoS98hMwNE9ThOnw2a5by9YoG0bKmeKqX8.K7GrloIJQO', 'tumbaga-kdt@corp.khi.co.jp', 'tumbaga-kdt/P/KHI', ''),
(128, 'rcvillatuya', 407, '$2y$10$yYVsOG05J5pjX4F6RT6JHeIpXIe7xcpYNZVvBIIH5BPcvcVV66bO6', '$2y$10$7AiKwMFhB3WBDvo.d7.xRuX9FXrUDiuEU4JhRt95CLO2W91Sv4N6G', 'villatuya-kdt@corp.khi.co.jp', 'villatuya-kdt/P/KHI', ''),
(129, 'earvinjames', 409, '$2y$10$qKVJfaERZocF2mfLz8tAU.YsHj5zcydPKwDj0I3wPTHpcv6/k2s2i', '$2y$10$iEoODQgG7TPxCLsgme6ouOlWRYC3O0n3BVNpZjlf/62uCaP8R0Yje', 'delacruz-kdt@corp.khi.co.jp', 'delacruz-kdt/P/KHI', ''),
(130, 'elyparra', 410, '$2y$10$xyjAKnZEo.vmreEWfgt.LuX/AypjICjmTfxBLCReqggpfZh33IwH6', '$2y$10$jeNAhdHf41MkQAl8i3AUyuFh9qvkamiEeVA4F.tou1jvJnYczVyyW', 'parra-kdt@corp.khi.co.jp', 'parra-kdt/P/KHI', ''),
(131, 'malou', 411, '$2y$10$L8OMq01PkzO/uQlYvtywVuC90Yh8qfNw7QbGf3i6ihBgyz4ecJQ92', '$2y$10$C3ElXjFnS1JOAqjkg.W22.83vMRm37oYHSAXFpfOHUb5K3sDTN7s2', 'manalo-kdt@corp.khi.co.jp', 'manalo-kdt/P/KHI', ''),
(132, 'reenan', 412, '$2y$10$.DQHhg51//Kj9DIv.8liMeKnnP1tjH/Sr3/kXSNNhh36D.bfHPrBe', '$2y$10$P9cq3gRbHMfKpkl0b4b4vuLk//Z9x/1lUJSx3KAck2K532871jdri', 'rivera-kdt@corp.khi.co.jp', 'rivera-kdt/P/KHI', ''),
(133, 'wendz', 413, '$2y$10$uhL4fxF2ZSXtdrw/8lXcaeQ4PnkJMx.J7/yho3H8X9f8YEHFuo2v.', '$2y$10$gB8JcYRB8rXD1OAZFV.UB.R6FzZ8NG5FloBJakQKaeX01QREXtFdK', 'anorico-kdt@corp.khi.co.jp', 'anorico-kdt/P/KHI', ''),
(134, 'wilhelm', 414, '$2y$10$Z5Ts033Zgzfj3ATYC3jrdOV0r56xLjak4RHGxxdonEWQqjw2vpHTO', '$2y$10$Mq7LcVtT2sYeaDbcPEOvCetZB9WKvTcq8Ud.PGljzSMjTlX7KPA9C', 'antonio-kdt@corp.khi.co.jp', 'antonio-kdt/P/KHI', ''),
(135, 'philipj', 415, '$2y$10$QNuzLTUs55.If1kSJY4CS.N.6zZdoRkvUVduEswtfzsnitQDr6.8.', '$2y$10$Lni1m3GNUuG/rNI2nOdm2.jZMKUzDN0QfIX0xyot3Zcp9.mjJq/36', 'astrera-kdt@corp.khi.co.jp', 'astrera-kdt/P/KHI', ''),
(136, 'gene', 416, '$2y$10$AVPkxmWYEWGo/eJSiWGf6uJj5XwgTHl87hcpNrclUFOsIZcvQVqeC', '$2y$10$2w/DFcfbpOZRi9s/yumnUOcnt1dpuC.OqiHTM5b8mTT/N.fOgUWYi', 'floresca-kdt@corp.khi.co.jp', 'floresca-kdt/P/KHI', ''),
(137, 'darylb', 417, '$2y$10$Xwey8CzfMYisLxbmaxAW2.zBzD.mVuDw7Dn.UBwIXHunmkcRFa8D2', '$2y$10$ZCqrypYFBxs4GWRx5s91zOyrF7YDYG0WUETKTDtxY8ApXySxEi5I2', 'binayan-kdt@corp.khi.co.jp', 'binayan-kdt/P/KHI', ''),
(138, 'meriam', 419, '$2y$10$4zQdXX5yivVuhX6n4pyhluOpWwfUrX66ATk9kt9NWS7zIThkmWSIa', 'kdtpass', 'mesias-kdt@corp.khi.co.jp', 'mesias-kdt/P/KHI', ''),
(139, 'vin', 420, '$2y$10$tzrqa7Svmwb0swKvyoZyeOJ7ksWfSKdKuActYN3rBE8h2UDvs0rHu', '$2y$10$Wvy8Qcnuxz1d8qx8iGxMW.Kikfeht8vpWapv5XqhhRNB8Cnk17B4O', 'benedicto-kdt@corp.khi.co.jp', 'benedicto-kdt/P/KHI', ''),
(140, 'jjnazar', 421, '$2y$10$5nGLZMYygQ74orX7yAOZNuXRYGWJ8vaJR73zquu8n4ztvPsr9t4yS', '$2y$10$2xxv/noyv646bFLbkLr4reGAnPWkvN5MSQ3y9vmet1MwfvNZFHchi', 'nazar-kdt@corp.khi.co.jp', 'nazar-kdt/P/KHI', ''),
(141, 'lux', 422, '$2y$10$Oj6AC9RCAsXchcvnvsIeBO56ykVJGYhWFPLGOc.5mvlRlDHUgd6AC', '$2y$10$JUYImSgo25zXu1JeklHuVe9rFQjObtxK7XsXqni1o0XHqXdi.03gC', 'pimentel-kdt@corp.khi.co.jp', 'pimentel-kdt/P/KHI', ''),
(142, 'rensonc', 423, '$2y$10$0TpEDVquM4X82rs70UHdouHjviN0rzgrGEiD3Nk7GISYVrzfgHn.m', '$2y$10$rsoOCOczbjMcofn./BCAJuaqDqxO30cE7NwHSaq2lWY3bicY1JyBO', 'caro-kdt@corp.khi.co.jp', 'caro-kdt/P/KHI', ''),
(143, 'renzel', 424, '$2y$10$yAE/.J5MX/eQAuXPaPiH6uFjvhN7o0yoQO09mtVtc1ysAA0JdyFvW', '$2y$10$0e6faMpuzJr6lHwk406WMufYL8kxNbclV1r.s0v4lrmgLlsfq0Ugu', 'perez_r-kdt@corp.khi.co.jp', 'perez_r-kdt/P/KHI', ''),
(144, 'mbelen', 425, '$2y$10$vgK0bMsiJIbXynjvyx2AKuzNF7IU8sJISzUAYg4QoaY5RBBai6RHq', '$2y$10$hHb/THLwlkxiPWt2L7Yi0OIg70blULW.ahXTxZP/9O9mponidHI0u', 'belen_m-kdt@corp.khi.co.jp', 'belen_m-kdt/P/KHI', ''),
(145, 'kdtuazon', 426, '$2y$10$XFZ.l1E4OqSxvLvLnm3rce89lZlCd.kYL6A7qEwvOI6HPdXIxtnEW', '$2y$10$kzEiwRK8CI842EmDCiN.8.Of/hpLEMvHxb0GmMmi2sUXksO6.rhsC', 'tuazon-kdt@corp.khi.co.jp', 'tuazon-kdt/P/KHI', ''),
(146, 'julius', 427, '$2y$10$DkFPZ.eYeqV0UOfkP0t.le2YV9S8k5qv4iFYpJiSICLkro6GkBgm6', '$2y$10$osB4zO2OeKyF44H.ZR9DP.PnnCwrH4kA.Lay5Wq/fK5YLbjH/pLhG', 'fernandez-kdt@corp.khi.co.jp', 'fernandez-kdt/P/KHI', ''),
(147, 'vryan', 428, '$2y$10$m4QRj6OcJox65FqJR/.xLePnONivJEX50tP/nHbkeLMTOXhGAx6xW', '$2y$10$eTR9Hpqw2Ekk6UqQTT7QPuXuytzvSQmDWcxn/rqhrpA7Ulk6xTHXK', 'velasco-kdt@corp.khi.co.jp', 'velasco-kdt/P/KHI', ''),
(148, 'dmoralita', 429, '$2y$10$TwmUM2MxsZji/fXHhbo1IeJ2.ze8j2oaR9zjlty.G.7QZi0UqzAV2', '$2y$10$pLRAirmfrkUKuMjf9iis2utDX1VeNLtJh8.xCjLQinuv21l/y5wEu', 'moralita-kdt@corp.khi.co.jp', 'moralita-kdt/P/KHI', ''),
(149, 'zendy', 430, '$2y$10$VdFMOPyElGVjxvcWshhiWelzHqJJ/45YQ2E7reVX/GkoH5w49OWgG', '$2y$10$Rbv3y3LJ2u8JDYM0IVj.8OPnG9i8HP/OxxhIqgOzJeYxec7A0YoO2', 'ucol-kdt@corp.khi.co.jp', 'ucol-kdt/P/KHI', ''),
(150, 'cmacaraan', 432, '$2y$10$bK1zcc0p/DM7GuAvm02VceZU1xqXNllD/OdnpLWJQJOGkfMHkc5KC', '$2y$10$iIO8mRbDOAbdGzfc9DaZd.pHO19JVfQ0ZJ2WvWYE9Kh8eqgLGiDdO', 'macaraan-kdt@corp.khi.co.jp', 'macaraan-kdt/P/KHI', ''),
(151, 'alyssa', 433, '$2y$10$z.X2Va.wolCrzQar1eSs0uNGw5Limy.34KE2ZaHdchXGXj0xECVjC', '$2y$10$4ej0i.qmJNDJYBJSM4/.M.54U7oLRTgkJzXCosWF.lDDnu/YkJiam', 'ramos-kdt@corp.khi.co.jp', 'ramos-kdt/P/KHI', ''),
(152, 'vilmer', 434, '$2y$10$HGZCzC9ma72Sznmx2xzg3.7KLN/aFjJhvPQc2bxm7q8AdbtRMbXsy', '$2y$10$vHuixTK9MOEFTvzFrQNdMuP21mn92yzsOlB5GM0FGKmZ.8ryVHDzW', 'pilis-kdt@corp.khi.co.jp', 'pilis-kdt/P/KHI', ''),
(153, 'kbasibas', 435, '$2y$10$EHGitjjZS5WQtMO4IdaggOQ2Y5nHkWbr2ZsW7s8SqLbfqr..UvD5m', '$2y$10$L3zC/0l.yj0kp7/bke4Jx.WF9JpQ.I8TUlvKkuCK4m4gi3Wpa2eNO', 'basibas-kdt@corp.khi.co.jp', 'basibas-kdt/P/KHI', ''),
(154, 'eugene', 436, '$2y$10$K4aZEZnHqyu1OaLUJunwFuXAtuZTTh1.RdPMrdRO2MN8Kxq5/whAi', '$2y$10$7S.SFzH9nzNHZSHxIKYxTufmxzVSytRuFhFhKB25Kv8D7ZZM1GEAe', 'vinas-kdt@corp.khi.co.jp', 'vinas-kdt/P/KHI', ''),
(155, 'dickfrancis', 437, '$2y$10$51Jwl/Yp2r.WqhOEcYPmKeAJboIgvT3cbdRjnmYcYKQQbqWSwxNIC', '$2y$10$FQwkK2P1JpIk9A6xN/g8COePuQEoYOxhz/j4.Zr4DUHUINArVyIgm', 'callores-kdt@corp.khi.co.jp', 'callores-kdt/P/KHI', ''),
(156, 'jc', 438, '$2y$10$WypWSoDVE70M171RCra80Oh0QWZw7J2ICFniSRGo/ICYWJVve.hzu', '$2y$10$O/dQNxsCWvE7slGfAsx5lutlHun9uOpTmebNceMtQVFyHXHRoEDIK', 'reyes_jc-kdt@corp.khi.co.jp', 'reyes_jc-kdt/P/KHI', ''),
(157, 'carroyo', 439, '$2y$10$05LRuo47xuoebJBd4.0sP.YbEZhS0uV5goXRZuryNyY2JZeU8ttGO', '$2y$10$MIsekFdP8pGvs3qGqZj.1.RgPHXwL1OgA1aeP840T0NWuNQ4hWX1O', 'arroyo-kdt@corp.khi.co.jp', 'arroyo-kdt/P/KHI', ''),
(158, 'chelly', 440, '$2y$10$dLmPwYTBVHBl3DDXXdR34u2/JOB8dgmAXXyOYShGErikw1RwL0QUa', '$2y$10$5y8j4vXcTnS37aNrTURdr.CYp7mvC3IvdSHLOLwDweb3TPnlxYqh2', 'panginbayan-kdt@corp.khi.co.jp', 'panginbayan-kdt/P/KHI', ''),
(159, 'ken', 444, '$2y$10$M38fjXmbp3rHdZqpyr4BmemdYqvM5oQB1Uu.3N.TgXxdWCTT89PW.', '$2y$10$pv2PP7m0jxuCtX0EOLAIbuy5J.gKw2eUYFzi92O8npBDbOBhqze1u', 'tobias_k-kdt@corp.khi.co.jp', 'tobias_k-kdt/P/KHI', ''),
(160, 'ruth', 445, '$2y$10$A2uz5lnP8uLgrJuh0mPi6uL0ONKoHJxi88q08QZhUgYJuMIaRdzM6', 'kdtpass', 'honrado-kdt@corp.khi.co.jp', 'honrado-kdt/P/KHI', ''),
(161, 'maco', 447, '$2y$10$yZtTBFqg2zRUn3pGCuo4JuQZsY9mxv98jwDdr7qxcbziopBXyEKq2', '$2y$10$fK.qxw3zkUocakdFC9Q0deGDQZTcIF8xXm9WWs4CHsIXiBzhuH.gK', 'medrano-kdt@corp.khi.co.jp', 'medrano-kdt/P/KHI', ''),
(162, 'che', 448, '$2y$10$e004FuW1p2P/LNMhOpYvUelzrUt4pQDVgpD.VtHOBoBV8jab6VN56', '$2y$10$FfBZdbocdYN4aBXvifVOU.MpEMlIjDs41/r.JBg/t.u3UL9fMzyAC', 'soliven-kdt@corp.khi.co.jp', 'soliven-kdt/P/KHI', ''),
(163, 'meyrvin', 449, '$2y$10$wA1lJqdTcZqEXEL2FizinOQ5FQAN4iOnZCXHlTj/f.G/1eDZU1imC', '$2y$10$VvXxM283BLOm7jk3FxtpG.7LiuRKGevEo37dHJZks7QH3FC1JMimy', 'viado-kdt@corp.khi.co.jp', 'viado-kdt/P/KHI', ''),
(164, 'kimmy', 450, '$2y$10$IkBCygxTIxHRNNcuGsFb5OvC8jOMGTpTlZRT96RRQ3.BDw/QbieNK', '$2y$10$cSY92vebaMODo0rCfwmuT.F7xIqstjh7FBFvY/kzk/1De/NjO6hP2', 'casem-kdt@corp.khi.co.jp', 'casem-kdt/P/KHI', ''),
(165, 'guiao', 451, '$2y$10$dFeIAsZ6nPoPjlrmigMEuuzXITd9vXag1Uf2DbmmRrJbwP43D8jZK', 'kdtpass', 'guiao-kdt@corp.khi.co.jp', 'guiao-kdt/P/KHI', ''),
(166, 'scotty', 452, '$2y$10$cZFe55rlkq/WSvJV3Vlz2eFQCvO63ZPPByZ7162dM174z3PtrdLia', '$2y$10$lm4lWMv4TSEPFSuACJILGOfVEXWayAK3cKYB0MQYxDr/MSMTyX0X.', 'nigos-kdt@corp.khi.co.jp', 'nigos-kdt/P/KHI', ''),
(167, 'armas', 454, '$2y$10$TBI6M1499oQGWlWqE.KsLe4tDTT3fJlOsYuaW/GPjOAINdK7nowtm', '$2y$10$tFitYcDzd9lnhcKuUhjLmOzT8and8F8XrCPEFub/QaNzpfFTOotIy', 'armas-kdt@corp.khi.co.jp', 'armas-kdt/P/KHI', ''),
(168, 'vincen', 455, '$2y$10$bGMcBmJm7c.2VHeqdJMBguKHm9l5ZxD02Th0YbLwZN74s801hm5.O', '$2y$10$k3.2KfZgsEgzrvkGbxdnF.nujm88uE7LK.xzDq4zU5PBl3ZWvvZyG', 'manalo_v-kdt@corp.khi.co.jp', 'manalo_v-kdt/P/KHI', ''),
(169, 'maxxs', 456, '$2y$10$kY7KVW7NpsmUoZSuoOokSO2AbcuuUi/DyntBItpJg2OiZtqtXq1ey', '$2y$10$ScjCVpvOaYOGX7RIhy4/TedqUg4Azsi0mZamKi/2oIfT63v8fp6BO', 'rivera_m-kdt@corp.khi.co.jp', 'rivera_m-kdt/P/KHI', ''),
(170, 'rennel', 459, '$2y$10$VbX8ZYjKOgHGhtz0Mu9yR.HNfaF71FjQhKhqKSKbF.bdPBsMF/5Hu', '$2y$10$AR3nBQoHgTVvrv.h/HUlLONEkMXB0cfEuw/2pZqn3ucfo2vBcpHMC', 'cutaran-kdt@corp.khi.co.jp', 'cutaran-kdt/P/KHI', ''),
(171, 'eurjhon', 460, '$2y$10$9EdMUbhAfwwYG8VRkmhNAONbvB0qpwatYnN0EzWRtGbEn24J1hAa.', '$2y$10$F4TWrp/p8ALfInS4c.tnk.Zef3y52Iq9UE3LnSryK.7mXFCugbyPS', 'berongoy-kdt@corp.khi.co.jp', 'berongoy-kdt/P/KHI', ''),
(172, 'hannah', 461, '$2y$10$kXc..3746NhKiZPopbrKXeQWaV88s8KFoK/6CGq9vUBwX4MpXnWUu', '$2y$10$a2vbMXOczJVfPrKnC9NyGuniCPH2nyBLcIEce7PRIuM1yA3J/7knG', 'bayquen-kdt@corp.khi.co.jp', 'bayquen-kdt/P/KHI', ''),
(173, 'luize', 462, '$2y$10$ll/SfpjkRmuL4kIyB1iiU.Q5svXQo8af13Q06TS4kTqGPrHSFtOQC', '$2y$10$udRKAvdwI2zDziFvJDupr.Nqk7jFb8gL7kVEG65tLwA0aLYg65SmC', 'santos-kdt@corp.khi.co.jp', 'santos-kdt/P/KHI', ''),
(174, 'riz', 463, '$2y$10$hIMWuCM37F0ZdLYzohdUx.c9Rh5qjXUluvXITJYmWX3z5xGiVmRxe', '$2y$10$Z4hdOqJZP5J1tAi9owcdi.Lk.3Gx9kWb.IFyzavJtDEkhyJCmD9zq', 'reyes_r-kdt@corp.khi.co.jp', 'reyes_r-kdt/P/KHI', '3jZ6b5YXolWK4RkGqBL1'),
(175, 'josh', 464, '$2y$10$wOSjsVI1tUX1RRj1DyEl8eRfKBOoISa3dTHnuH9R4Bgknukmia7iC', '$2y$10$xxYibB42/9YXlK4DRlo/HOpbRw98HrI7EfZLVSvR7EoZueEMaLcXm', 'coquia-kdt@corp.khi.co.jp', 'coquia-kdt/P/KHI', ''),
(176, 'felix', 465, '$2y$10$gy73jvjTSOiLk/BtiRaz/eWwNAFNIG9bY3HePUNQY87elu.B4YPyS', '$2y$10$.k.OpZ9FpEWl/o7ZLuZdpuwSu/2a2/Nkrf3ukdHKNWcStiErXvBVK', 'petate-kdt@corp.khi.co.jp', 'petate-kdt/P/KHI', 'testonly'),
(177, 'alvinjohn', 466, '$2y$10$c6VA8RBnPafyMlEnt.WeP.ikTBW6BsQI3izCloSzE1iK5k8Bepk4a', '$2y$10$QDKY2nTKx845fiTLHbE8NOPpyULKW6i/SS2TdP0nxDsJYnqypT2K.', 'aganan-kdt@corp.khi.co.jp', 'aganan-kdt/P/KHI', ''),
(178, 'aldrin', 467, '$2y$10$nCevqy0fjJ8dRVkwcgJBQOTxshLhEYQmEsCLUvSLncS5uQ554U2s2', '$2y$10$GbV4/b8FzmPCRgl7EASFiubb24Gx.TGRCnNB/aD3wBQUYVPkLiQi.', 'camunggol-kdt@corp.khi.co.jp', 'camunggol-kdt/P/KHI', ''),
(179, 'aarongamez', 468, '$2y$10$em.skvcK44rjCRi3W3aHMOv.BFNxWJNpZkgw2q2WMdhYK/mkvgzFm', '$2y$10$gKAOVaKGg3Skflzz.c1jVunZPq8/SEfnv5UXwiWheO8rHEq/kDg.i', 'gamez-kdt@corp.khi.co.jp', 'gamez-kdt/P/KHI', ''),
(180, 'takenaka_yu', 446, '$2y$10$7s8ZvEto4H0xkUdaBOGQReXIWOSKpHFPV7Ur6eIUCvwYDoSdnOG7W', '$2y$10$YhyLcwHxM53ws9ZhVAUXvuOXXs0NVX8tMOwqSuKa4.liR/nW.su6K', 'takenaka_yu@khi.co.jp', 'takenaka_yu/P/KHI', ''),
(181, 'joelarabilla', 469, '$2y$10$fi6khpucDHEaXElExn28Mu5Pm8W2KoIkgx/LIEO7Xvn0YWqOqYPVu', '$2y$10$GrcYOtYn8QkHfL3juNEtQuNKi9YA1ydVk2h6a.X3VF67gnEfORueW', 'arabilla-kdt@corp.khi.co.jp', 'arabilla-kdt/P/KHI', ''),
(182, 'ariesleguin', 470, '$2y$10$zvkJ/nofWZF5gEmqxmidqeCh2G9APwhm1cby928PTPpEylLLkQyw.', '$2y$10$/lJPfoz.OZaIqb5oFVtJ8Onj89GGVXroEUChAweu8lFgXrfQQ.kIu', 'leguin-kdt@corp.khi.co.jp', 'leguin-kdt/P/KHI', '24p0yfIvNu7xwmiYqKEc'),
(183, 'markrian', 471, '$2y$10$ak0/ppNWPRDpluNPI6bK0.SWkdiyVm4dmIzY/ju1t4gtFxDnj1x/6', '$2y$10$NshkUUU1X7CEErO0kW113uXXLKlVhbJPsN2gxe4xu7GOBfhtQJA2O', 'chavez-kdt@corp.khi.co.jp', 'chavez-kdt/P/KHI', ''),
(184, 'nelson', 472, '$2y$10$wA3XvE4XlrCops4eOtwXA.oLnssOZM4aPg9Kcvfp3k168bQDvbbUW', '$2y$10$k961KZLOhK4VfFufE.Y9AOivApdVKDj/nIJNz5t9tWaNl/TrB//ru', 'lazaro_n-kdt@corp.khi.co.jp', 'lazaro_n-kdt/P/KHI', ''),
(185, 'kennethdomaoal', 473, '$2y$10$gveyZJNYa9yiOAk/8pCLv.xTbm1ol05FvgPJYL90n46dfACTtc3nC', '$2y$10$8Ib9G1ArtFFhpPMLuGiaZOnviQ3acn6.3U7Sg7rql/PYtr2ZP2Nqi', 'domaoal-kdt@corp.khi.co.jp', 'domaoal-kdt/P/KHI', ''),
(186, 'nicole', 474, '$2y$10$cSCXGWBTrgwR4XVCeRhRr./jDsBIlK8T6cCepEySpEVx.d6EbmnGC', '$2y$10$u4ardOemBryH6jfa.t1YT.bRlCWsxwHU83FIom76lrKn8EVwwJah6', 'segovia-kdt@corp.khi.co.jp', 'segovia-kdt/P/KHI', ''),
(187, 'jayr', 475, '$2y$10$aWGrjueAP0AykAGdASLSbu7v.du4Zw68JU4ahPBCfJ.T9BdjLv91S', '$2y$10$dhi9gfj0Q5FsYbKPozfwF.RUgmYlJghA.SWK7bvLUoft7nzJwD.cy', 'delrosario-kdt@corp.khi.co.jp', 'delrosario-kdt/P/KHI', ''),
(188, 'carlrey', 486, '$2y$10$wB62yCB5VmEXINAdNT56neiN1w9h7erMmOZ.AAvo9k4fluO3LlYR6', '$2y$10$Rk/Q1f1HfZLmPpOEEuKU5.n/5fO.rdarzhioSWcZKen6l46MlsVxG', 'maximo-kdt@corp.khi.co.jp', 'maximo-kdt/P/KHI', ''),
(189, 'vonjoemar', 477, '$2y$10$QJM90QPsF/PyhttsxNlkx.d9z94FCZyPsJ8GPSwQYBSc8IntzLkb.', '$2y$10$VHvUMqBBubA7mQV5b8oMBOz4PenaNON6tjlc6hsVFX6BFQhAO8tbm', 'callanta-kdt@corp.khi.co.jp', 'callanta-kdt/P/KHI', ''),
(190, 'angelobamba', 478, '$2y$10$LBVkCveqvw6Y.rKdIM4.YOC7fI2pg4Pgh9vXigYGY8lC2Z9QrOSCu', '$2y$10$znLiWQXx8caoE3AdCyOHIewao/1m9pB5uDQsQg8C.XkgRL9Pd5.Iy', 'bamba-kdt@corp.khi.co.jp', 'bamba-kdt/P/KHI', ''),
(191, 'seanvinze', 479, '$2y$10$DDaNIWuBgKyrqJKml6YMkeYkOFIJcjNOuTOL1HVP.HJ8jCodef5aC', '$2y$10$Iyjmn1R8n3t5iyh8QsvFq.g9JMv2BensIQWnzALC6qT2yt4CaW8B6', 'abella-kdt@corp.khi.co.jp', 'abella-kdt/P/KHI', ''),
(192, 'christianmari', 480, '$2y$10$tR7UekFHw.ff4G5v9NM2VOAa/bKlEZlWhJKbOPOP4k8GUEZTfyp1.', '$2y$10$FIVNLoLE1Pd3gRzAZIC9YeMmCULRadEUh7sT7Ss0DwO9Sglj87GQC', 'tamayo-kdt@corp.khi.co.jp', 'tamayo-kdt/P/KHI', ''),
(193, 'johnmeynard', 481, '$2y$10$LGnif2AhBzuKaj54M4eMJO3FnwITa0cOO1CPrsiI3zeS/dXwxjs8S', '$2y$10$pxLAZfBmRCKbR7/IkijXDeIyTCEkCmHMBANu1q9gMjsOIA1GQF6nO', 'tanpian-kdt@corp.khi.co.jp', 'tanpian-kdt/P/KHI', ''),
(194, 'xavierdwight', 482, '$2y$10$aCtlzQghO/sQuQiTOwMnrO8GAqeQS0hVd7ZZLBapyI8lp7VRgyqUi', '$2y$10$4wtm3zaqYOKEds9vf0iiRuExG4sf3zvVHZcv/QTJ...d3LeThn/Jy', 'ramirez-kdt@corp.khi.co.jp', 'ramirez-kdt/P/KHI', ''),
(195, 'annewilyn', 483, '$2y$10$w89zct30EJDg6HawcAhyT.2y/E983QxXKeCWNMZ4WC12mu3WafxHC', '$2y$10$eXKPNA7i3ICseqYIdti7IOiR7COouxMtDU6jgsU7cl6rcy/zcCVMK', 'bautista_anne-kdt@corp.khi.co.jp', 'bautista_anne-kdt/P/KHI', ''),
(196, 'edgar', 484, '$2y$10$.o3UfTJIRMihtdOoGbfgnOdUqVDIWBM48LkpQ8vzo7WZFEy9Sstf.', '$2y$10$N2i3y0PdtwmZUYy7Bin1dOsFajLKRamyfWsQcni.sR6Fqop.urVuu', 'jonson-kdt@corp.khi.co.jp', 'jonson-kdt/P/KHI', ''),
(197, 'seannekyle', 485, '$2y$10$/Lz2PivvwoqOZ2H1QcUqMeKME5mKseja41FDareDwkCp1WS85NjZi', '$2y$10$h/3tL6kVOJJTWf7a8o3ap.7bo5SnyxmPTC50OmBenw6q8y7Mgid8m', 'pangilinan-kdt@corp.khi.co.jp', 'pangilinan-kdt/P/KHI', ''),
(198, 'Collene ', 487, '$2y$10$9wis9Ej5GuNrBQ6VT86ZK.Ezq8SdsAJxKfE29xkC0h.GDPFpKJB4i', '$2y$10$7EC2guVS/7BDvfUAPP7KfutaCClrOPnfw.SGKKijDrIVOA4LjfwlK', 'medrano_c-kdt@corp.khi.co.jp', 'medrano_c-kdt/P/KHI', ''),
(199, 'Glenda', 488, '$2y$10$z2QvuNonJfSgbO.6O8m34OFSKROzVCVEy2esokwf6Wlrnr.ZgBrtW', '$2y$10$mAlP1f9ZhAjzzITTYQvvzOgE3MckTkEri0t6j0731L4yGKXJ1l/xq', 'gulam-kdt@corp.khi.co.jp', 'gulam-kdt/P/KHI', '');

-- --------------------------------------------------------

--
-- Table structure for table `kdtoptions`
--

CREATE TABLE `kdtoptions` (
  `fldID` int(20) NOT NULL,
  `fldEmployeeNumber` int(20) NOT NULL,
  `fldUser` varchar(50) NOT NULL,
  `fldMRRSReserve` int(1) NOT NULL DEFAULT 0,
  `fldMRRSAdmin` int(1) NOT NULL DEFAULT 0,
  `fldMRRSWholeDay` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kdtoptions`
--

INSERT INTO `kdtoptions` (`fldID`, `fldEmployeeNumber`, `fldUser`, `fldMRRSReserve`, `fldMRRSAdmin`, `fldMRRSWholeDay`) VALUES
(1, 7, 'toni', 0, 0, 0),
(2, 8, 'van', 0, 0, 0),
(3, 10, 'khi', 0, 0, 0),
(4, 18, 'wilson', 0, 0, 0),
(5, 21, 'kuyabert', 0, 0, 0),
(6, 25, 'OLIVER', 0, 0, 0),
(7, 30, 'fher', 0, 0, 0),
(8, 34, 'bosstony', 0, 0, 0),
(9, 37, 'llanes', 0, 0, 0),
(10, 40, 'aris', 0, 0, 0),
(11, 43, 'rommel', 0, 0, 0),
(12, 55, 'april', 0, 0, 0),
(13, 61, 'czar', 0, 0, 0),
(14, 101, 'anne', 0, 0, 0),
(15, 104, 'LOU', 0, 0, 0),
(16, 107, 'etuc', 0, 0, 0),
(17, 117, 'mae', 0, 0, 0),
(18, 121, 'arlene', 0, 0, 0),
(19, 122, 'kuyarick', 0, 0, 0),
(20, 134, 'brix', 0, 0, 0),
(21, 145, 'ryan', 0, 0, 0),
(22, 158, 'ramir', 0, 0, 0),
(23, 172, 'maine', 0, 0, 0),
(24, 173, 'ice', 0, 0, 0),
(25, 174, 'roel', 0, 0, 0),
(26, 185, 'ryanm', 0, 0, 0),
(27, 194, 'max', 0, 0, 0),
(28, 209, 'ernesto', 0, 0, 0),
(29, 212, 'edmon', 1, 1, 1),
(30, 215, 'michaelp', 0, 0, 0),
(31, 221, 'gerard', 0, 0, 0),
(32, 222, 'jeffrey', 0, 0, 0),
(33, 223, 'jobert', 0, 0, 0),
(34, 224, 'bles', 0, 0, 0),
(35, 226, 'martee', 0, 0, 0),
(36, 230, 'mark', 0, 0, 0),
(37, 238, 'sese', 0, 0, 0),
(38, 240, 'christian', 0, 0, 0),
(39, 243, 'sheena', 0, 0, 0),
(40, 252, 'rex-al', 0, 0, 0),
(41, 256, 'cheng', 0, 0, 0),
(42, 257, 'abel', 0, 0, 0),
(43, 259, 'rey', 0, 0, 0),
(44, 260, 'rv', 0, 0, 0),
(45, 261, 'amor', 0, 0, 0),
(46, 262, 'cantara', 0, 0, 0),
(47, 263, 'henry', 0, 0, 0),
(48, 264, 'louis', 0, 0, 0),
(49, 265, 'amie', 0, 0, 0),
(50, 268, 'sandoval', 0, 0, 0),
(51, 270, 'carlo', 0, 0, 0),
(52, 272, 'vince', 0, 0, 0),
(53, 279, 'lpanopio', 0, 0, 0),
(54, 281, 'cura', 0, 0, 0),
(55, 283, 'adami', 0, 0, 0),
(56, 284, 'james', 0, 0, 0),
(57, 288, 'jhon', 0, 0, 0),
(58, 290, 'joma', 0, 0, 0),
(59, 291, 'rowel', 0, 0, 0),
(60, 293, 'jasper', 0, 0, 0),
(61, 295, 'moreno', 0, 0, 0),
(62, 296, 'macalalad', 0, 0, 0),
(63, 299, 'bryan', 0, 0, 0),
(64, 301, 'joshua', 0, 0, 0),
(65, 302, 'sampaga', 0, 0, 0),
(66, 304, 'daisy', 0, 0, 0),
(67, 305, 'roderick', 0, 0, 0),
(68, 306, 'kervin', 0, 0, 0),
(69, 307, 'vec', 1, 1, 1),
(70, 310, 'tommy', 0, 0, 0),
(71, 311, 'jorge', 0, 0, 0),
(72, 312, 'adel', 0, 0, 0),
(73, 313, 'albert', 0, 0, 0),
(74, 314, 'dickenson', 0, 0, 0),
(75, 316, 'cj', 0, 0, 0),
(76, 320, 'jeckzay', 0, 0, 0),
(77, 321, 'charm', 0, 0, 0),
(78, 322, 'ester', 0, 0, 0),
(79, 323, 'vhin', 0, 0, 0),
(80, 328, 'nomer', 0, 0, 0),
(81, 329, 'je', 0, 0, 0),
(82, 330, 'bert', 0, 0, 0),
(83, 332, 'chrisdegz', 0, 0, 0),
(84, 333, 'kel', 0, 0, 0),
(85, 334, 'jhun', 0, 0, 0),
(86, 335, 'aljohn', 0, 0, 0),
(87, 338, 'ross', 0, 0, 0),
(88, 344, 'em', 0, 0, 0),
(89, 345, 'rocaunga', 0, 0, 0),
(90, 346, 'yhelle', 0, 0, 0),
(91, 348, 'jltobias', 0, 0, 0),
(92, 350, 'josephcc', 0, 0, 0),
(93, 352, 'johndavid', 0, 0, 0),
(94, 353, 'raffy', 1, 1, 1),
(95, 355, 'jommuel', 1, 1, 1),
(96, 356, 'lian', 0, 0, 0),
(97, 357, 'jomari', 0, 0, 0),
(98, 358, 'xanxane', 0, 0, 0),
(99, 364, 'Kimbrian', 0, 0, 0),
(100, 365, 'lara', 0, 0, 0),
(101, 367, 'marci', 0, 0, 0),
(102, 370, 'candy', 1, 1, 1),
(103, 371, 'ysay', 0, 0, 0),
(104, 372, 'gerald', 0, 0, 0),
(105, 373, 'bong', 0, 0, 0),
(106, 374, 'domini', 0, 0, 0),
(107, 376, 'karenv', 0, 0, 0),
(108, 377, 'gibo', 0, 0, 0),
(109, 378, 'jhen', 0, 0, 0),
(110, 381, 'gelo', 0, 0, 0),
(111, 382, 'arvin', 0, 0, 0),
(112, 383, 'bellenabi', 0, 0, 0),
(113, 384, 'al', 0, 0, 0),
(114, 385, 'mia', 0, 0, 0),
(115, 386, 'dennistan', 0, 0, 0),
(116, 387, 'rbalgoma', 0, 0, 0),
(117, 388, 'bernico', 0, 0, 0),
(118, 389, 'nikkomiranda', 0, 0, 0),
(119, 390, 'cmgarcia', 0, 0, 0),
(120, 391, 'catherine', 0, 0, 0),
(121, 393, 'francis', 0, 0, 0),
(122, 394, 'leah', 0, 0, 0),
(123, 395, 'Gladys', 0, 0, 0),
(124, 396, 'lacsa', 0, 0, 0),
(125, 397, 'ren', 0, 0, 0),
(126, 398, '', 0, 0, 0),
(127, 401, 'mikilaureano', 0, 0, 0),
(128, 402, 'marvz', 0, 0, 0),
(129, 403, 'laarni', 0, 0, 0),
(130, 404, 'geneowen', 0, 0, 0),
(131, 406, 'jep', 0, 0, 0),
(132, 407, 'rcvillatuya', 0, 0, 0),
(133, 409, 'earvinjames', 1, 1, 1),
(134, 410, 'elyparra', 0, 0, 0),
(135, 411, 'malou', 0, 0, 0),
(136, 412, 'reenan', 0, 0, 0),
(137, 413, 'wendz', 0, 0, 0),
(138, 414, 'wilhelm', 0, 0, 0),
(139, 415, 'philipj', 0, 0, 0),
(140, 416, 'gene', 0, 0, 0),
(141, 417, 'darylb', 0, 0, 0),
(142, 419, 'meriam', 0, 0, 0),
(143, 420, 'vin', 0, 0, 0),
(144, 421, 'jjnazar', 0, 0, 0),
(145, 422, 'lux', 0, 0, 0),
(146, 423, 'rensonc', 0, 0, 0),
(147, 424, 'renzel', 0, 0, 0),
(148, 425, 'mbelen', 0, 0, 0),
(149, 426, 'kdtuazon', 0, 0, 0),
(150, 427, 'julius', 0, 0, 0),
(151, 428, 'vryan', 0, 0, 0),
(152, 429, 'dmoralita', 0, 0, 0),
(153, 430, 'zendy', 0, 0, 0),
(154, 432, 'cmacaraan', 0, 0, 0),
(155, 433, 'alyssa', 0, 0, 0),
(156, 434, 'vilmer', 0, 0, 0),
(157, 435, 'kbasibas', 0, 0, 0),
(158, 436, 'eugene', 0, 0, 0),
(159, 437, 'dickfrancis', 0, 0, 0),
(160, 438, 'jc', 0, 0, 0),
(161, 439, 'carroyo', 1, 1, 1),
(162, 440, 'chelly', 1, 1, 1),
(163, 444, 'ken', 0, 0, 0),
(164, 445, 'ruth', 0, 0, 0),
(165, 446, 'takenaka_yu', 0, 0, 0),
(166, 447, 'maco', 0, 0, 0),
(167, 448, 'che', 0, 0, 0),
(168, 449, 'meyrvin', 0, 0, 0),
(169, 450, 'kimmy', 0, 0, 0),
(170, 451, 'guiao', 0, 0, 0),
(171, 452, 'scotty', 0, 0, 0),
(172, 454, 'armas', 0, 0, 0),
(173, 455, 'vincen', 0, 0, 0),
(174, 456, 'maxxs', 0, 0, 0),
(175, 459, 'rennel', 0, 0, 0),
(176, 460, 'eurjhon', 0, 0, 0),
(177, 461, 'hannah', 0, 0, 0),
(178, 462, 'luize', 0, 0, 0),
(179, 463, 'riz', 0, 0, 0),
(180, 464, 'josh', 1, 1, 1),
(181, 465, 'felix', 1, 1, 1),
(182, 466, 'alvinjohn', 0, 0, 0),
(183, 467, 'aldrin', 0, 0, 0),
(184, 468, 'aarongamez', 0, 0, 0),
(187, 2001, 'toni', 0, 0, 0),
(188, 2002, 'rommel', 0, 0, 0),
(189, 469, 'joelarabilla', 0, 0, 0),
(190, 470, 'ariesleguin', 0, 0, 0),
(191, 471, 'markrian', 0, 0, 0),
(192, 472, 'nelson', 0, 0, 0),
(193, 473, 'kennethdomaoal', 0, 0, 0),
(194, 474, 'nicole', 0, 0, 0),
(195, 475, 'jayr', 0, 0, 0),
(196, 486, 'carlrey', 0, 0, 0),
(197, 477, 'vonjoemar', 0, 0, 0),
(198, 478, 'angelobamba', 0, 0, 0),
(199, 479, 'seanvinze', 0, 0, 0),
(200, 480, 'christianmari', 0, 0, 0),
(201, 481, 'johnmeynard', 0, 0, 0),
(202, 482, 'xavierdwight', 0, 0, 0),
(203, 483, 'annewilyn', 0, 0, 0),
(204, 484, 'edgar', 0, 0, 0),
(205, 485, 'seannekyle', 0, 0, 0),
(206, 487, 'Collene ', 0, 0, 0),
(207, 488, 'Glenda', 0, 0, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `emp_prof`
--
ALTER TABLE `emp_prof`
  ADD PRIMARY KEY (`fldID`);

--
-- Indexes for table `kdtbu`
--
ALTER TABLE `kdtbu`
  ADD PRIMARY KEY (`fldID`);

--
-- Indexes for table `kdtholiday`
--
ALTER TABLE `kdtholiday`
  ADD PRIMARY KEY (`fldID`);

--
-- Indexes for table `kdtlogin`
--
ALTER TABLE `kdtlogin`
  ADD PRIMARY KEY (`fldID`);

--
-- Indexes for table `kdtoptions`
--
ALTER TABLE `kdtoptions`
  ADD PRIMARY KEY (`fldID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `emp_prof`
--
ALTER TABLE `emp_prof`
  MODIFY `fldID` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=213;

--
-- AUTO_INCREMENT for table `kdtbu`
--
ALTER TABLE `kdtbu`
  MODIFY `fldID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `kdtholiday`
--
ALTER TABLE `kdtholiday`
  MODIFY `fldID` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `kdtlogin`
--
ALTER TABLE `kdtlogin`
  MODIFY `fldID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=200;

--
-- AUTO_INCREMENT for table `kdtoptions`
--
ALTER TABLE `kdtoptions`
  MODIFY `fldID` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=208;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
