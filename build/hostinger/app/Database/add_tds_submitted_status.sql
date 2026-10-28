-- TDS uploads await admin verification before moving to Paid.
ALTER TABLE payments MODIFY tds_status ENUM('Pending','Submitted','Paid') DEFAULT 'Pending';
