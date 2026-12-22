-- Sample Schools Data for Testing
USE teacher_management;

-- Insert sample schools
INSERT INTO schools (school_code, school_name, school_type, county, sub_county, ward, address, phone, email, principal_name, total_students, teacher_capacity, status) VALUES
('SCH001', 'Nairobi Central High School', 'high_school', 'Nairobi', 'Westlands', 'Parklands', 'Parklands Road, Nairobi', '0712345678', 'info@nairobicentralhs.ac.ke', 'Dr. James Mwangi', 1200, 60, 'active'),
('SCH002', 'Mombasa Secondary School', 'secondary', 'Mombasa', 'Mvita', 'Tononoka', 'Mombasa Road, Mombasa', '0723456789', 'admin@mombasasec.ac.ke', 'Mrs. Sarah Kamau', 800, 45, 'active'),
('SCH003', 'Kisumu Primary School', 'primary', 'Kisumu', 'Kisumu East', 'Market', 'Oginga Odinga Street, Kisumu', '0734567890', 'info@kisumuprimary.ac.ke', 'Mr. Peter Ochieng', 600, 30, 'active'),
('SCH004', 'Nakuru Girls High School', 'high_school', 'Nakuru', 'Nakuru Town', 'Menengai', 'Kenyatta Avenue, Nakuru', '0745678901', 'info@nakurugirlshs.ac.ke', 'Dr. Mary Wanjiru', 900, 50, 'active'),
('SCH005', 'Eldoret Technical College', 'college', 'Uasin Gishu', 'Eldoret East', 'Huruma', 'Uganda Road, Eldoret', '0756789012', 'admin@eldorettech.ac.ke', 'Prof. David Kipchoge', 1500, 80, 'active'),
('SCH006', 'Thika Secondary School', 'secondary', 'Kiambu', 'Thika Town', 'Township', 'Garissa Road, Thika', '0767890123', 'info@thikasecondary.ac.ke', 'Mr. John Githinji', 700, 40, 'active'),
('SCH007', 'Machakos Primary School', 'primary', 'Machakos', 'Machakos Town', 'Kalama', 'Moi Avenue, Machakos', '0778901234', 'admin@machakosprimary.ac.ke', 'Mrs. Grace Mutua', 500, 25, 'active'),
('SCH008', 'Nyeri Boys High School', 'high_school', 'Nyeri', 'Nyeri Town', 'Ruring\'u', 'Kimathi Way, Nyeri', '0789012345', 'info@nyeriboyshs.ac.ke', 'Dr. Patrick Kamau', 1000, 55, 'active'),
('SCH009', 'Kitale Mixed Secondary', 'secondary', 'Trans Nzoia', 'Kitale Town', 'Kapomboi', 'Kenyatta Street, Kitale', '0790123456', 'info@kitalemixed.ac.ke', 'Mr. Joseph Wekesa', 650, 38, 'active'),
('SCH010', 'Malindi Coastal Primary', 'primary', 'Kilifi', 'Malindi', 'Shella', 'Lamu Road, Malindi', '0701234567', 'admin@malindicoastal.ac.ke', 'Mrs. Fatuma Hassan', 450, 22, 'active'),
('SCH011', 'Kakamega High School', 'high_school', 'Kakamega', 'Lurambi', 'Butsotso Central', 'Mumias Road, Kakamega', '0712345670', 'info@kakamegahs.ac.ke', 'Dr. Wilson Shikuku', 1100, 58, 'active'),
('SCH012', 'Meru Technical Institute', 'college', 'Meru', 'Imenti South', 'Abogeta West', 'Meru-Nairobi Highway', '0723456781', 'admin@merutech.ac.ke', 'Prof. Alice Muthoni', 1300, 70, 'active'),
('SCH013', 'Embu Primary School', 'primary', 'Embu', 'Manyatta', 'Gaturi South', 'Moi Road, Embu', '0734567892', 'info@embuprimary.ac.ke', 'Mr. Stephen Njiru', 550, 28, 'active'),
('SCH014', 'Kisii Secondary School', 'secondary', 'Kisii', 'Kisii Central', 'Mwembe', 'Hospital Road, Kisii', '0745678903', 'admin@kisiisecondary.ac.ke', 'Mrs. Jane Moraa', 750, 42, 'active'),
('SCH015', 'Garissa Secondary School', 'secondary', 'Garissa', 'Garissa Township', 'Galbet', 'Lamu Road, Garissa', '0756789014', 'info@garissasecondary.ac.ke', 'Mr. Ahmed Mohamed', 600, 35, 'active');

-- Display inserted schools
SELECT COUNT(*) as 'Total Schools Inserted' FROM schools;
