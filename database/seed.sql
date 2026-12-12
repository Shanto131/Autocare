USE vehicle_service_db;
START TRANSACTION;

-- Demo password for every account below: password
-- PHP password_hash('password', PASSWORD_DEFAULT) compatible bcrypt hash.
INSERT INTO users(user_id,full_name,email,password,role) VALUES
(1,'AUTOCARE Administrator','admin@autocare.test','$2y$12$DCZO00w.Soue6ro3HQm5Cu3NL16wEMivwKySL0US6h3EK0Y4qzuYO','admin'),
(2,'Daniel Mechanic','daniel@autocare.test','$2y$12$DCZO00w.Soue6ro3HQm5Cu3NL16wEMivwKySL0US6h3EK0Y4qzuYO','mechanic'),
(3,'Oliver Mechanic','oliver@autocare.test','$2y$12$DCZO00w.Soue6ro3HQm5Cu3NL16wEMivwKySL0US6h3EK0Y4qzuYO','mechanic'),
(4,'Emma Johnson','emma@example.test','$2y$12$DCZO00w.Soue6ro3HQm5Cu3NL16wEMivwKySL0US6h3EK0Y4qzuYO','customer'),
(5,'Noah Williams','noah@example.test','$2y$12$DCZO00w.Soue6ro3HQm5Cu3NL16wEMivwKySL0US6h3EK0Y4qzuYO','customer');

INSERT INTO services(service_id,service_name,description,price) VALUES
(1,'Oil Change','Engine oil and oil filter replacement.',45.00),
(2,'Brake Inspection','Inspection of brake pads, discs and braking system.',35.00),
(3,'Full Vehicle Diagnostics','Computerised diagnostic scan and fault assessment.',60.00),
(4,'Tyre Replacement','Tyre fitting and balancing; tyre price may be additional.',50.00),
(5,'Battery Replacement','Battery health check and replacement labour.',30.00),
(6,'General Maintenance','Routine vehicle inspection and maintenance.',75.00);

INSERT INTO vehicles(vehicle_id,owner_id,brand,model,registration_number,production_year) VALUES
(1,4,'Toyota','Corolla','AUT-1001',2019),
(2,4,'Volkswagen','Golf','AUT-1002',2017),
(3,5,'BMW','320d','AUT-2001',2020),
(4,5,'Ford','Focus','AUT-2002',2016);

INSERT INTO appointments(appointment_id,vehicle_id,service_id,mechanic_id,appointment_date,notes,status) VALUES
(1,1,1,2,'2026-12-15 09:00:00','Please check oil level and filter.','Approved'),
(2,2,2,3,'2026-12-16 10:30:00','Customer reports a squeaking noise.','Pending'),
(3,3,3,2,'2026-12-08 11:00:00','Check engine warning light.','Completed'),
(4,4,5,3,'2026-12-09 13:00:00','Battery has difficulty starting.','Completed'),
(5,1,6,NULL,'2026-12-20 14:00:00','Routine maintenance requested.','Pending'),
(6,3,4,2,'2026-12-18 15:00:00','Inspect front tyres.','In Progress'),
(7,2,1,NULL,'2026-12-05 09:30:00','Customer cancelled booking.','Cancelled');

INSERT INTO service_records(record_id,appointment_id,repair_description,labour_cost,final_cost,completed_at) VALUES
(1,3,'Diagnostic scan completed. Fault code identified and cleared after inspection.',25.00,85.00,'2026-12-08 12:45:00'),
(2,4,'Battery tested and replaced. Charging system checked.',20.00,50.00,'2026-12-09 14:10:00');

COMMIT;
