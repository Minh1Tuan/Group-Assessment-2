DROP TABLE IF EXISTS eoi;

CREATE TABLE eoi (
  EOInumber INT NOT NULL AUTO_INCREMENT,
  jobref VARCHAR(10) NOT NULL,
  firstname VARCHAR(20) NOT NULL,
  lastname VARCHAR(20) NOT NULL,
  dayofbirth DATE NOT NULL,
  gender VARCHAR(10) NOT NULL,
  streetaddress VARCHAR(40) NOT NULL,
  suburb VARCHAR(40) NOT NULL,
  state VARCHAR(10) NOT NULL,
  postcode VARCHAR(10) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phonenumber VARCHAR(20) NOT NULL,
  skills VARCHAR(255) DEFAULT '',
  otherinfo TEXT,
  status ENUM('New', 'Current', 'Final') NOT NULL DEFAULT 'New',
  PRIMARY KEY (EOInumber)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO eoi (
  jobref, firstname, lastname, dayofbirth, gender,
  streetaddress, suburb, state, postcode, email,
  phonenumber, skills, otherinfo, status
) VALUES
('FED26', 'Minh', 'Nguyen', '2003-05-14', 'Male', '12 Nguyen Hue', 'Melbourne', 'VIC', '3000', 'minh.nguyen@example.com', '0412345678', 'HTML, CSS, PHP', 'Experienced with accessible UI components.', 'New'),
('UXD42', 'Lan', 'Tran', '2002-11-20', 'Female', '45 Flinders St', 'Sydney', 'NSW', '2000', 'lan.tran@example.com', '0423456789', 'Figma, Accessibility', 'Familiar with WCAG 2.2 AA auditing.', 'Current'),
('FED26', 'Khoa', 'Le', '2004-02-08', 'Male', '88 Queen St', 'Brisbane', 'QLD', '4000', 'khoa.le@example.com', '0434567890', 'JavaScript, Git', 'Strong front-end debugging skills.', 'Final');