SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE 'students'(
    'id' int (11) NOT NULL,
    'name' varchar (100) NOT NULL,
    'email' varchar(100) NOT NULL,
    'phone' int (9) NOT NULL,
    'course' varchar(100) NOT NULL,
    'enrollment_date' int (9) NOT NULL,
    'status' varchar (100) NOT NULL
    ); ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `students` (`id`, `name`, `email`, `phone`, `course`, `enrollment_date`, `status`) VALUES
(1, 'test', 'test@test.com', 123456789, 'Computer Science', 1640995200, 'Active');


ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);



ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2; 





    