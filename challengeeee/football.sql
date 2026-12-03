SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE players (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    surname VARCHAR(100),
    team VARCHAR(100),
    position VARCHAR(100),
    nationality VARCHAR(100),
    age INT
  ); ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `players` (`id`, `name`, `surname`, `team`, `position`, `nationality`, `age`) VALUES
(1, 'John', 'Doe', 'Team A', 'Forward', 'USA', 25);


ALTER TABLE `players`
  ADD PRIMARY KEY (`id`);



ALTER TABLE `players`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2; 





    