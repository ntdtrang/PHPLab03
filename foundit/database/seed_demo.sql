-- FoundIt demo seed data
-- Yêu cầu: đã có user với id = 1

INSERT INTO items (
    user_id,
    title,
    description,
    category,
    location,
    found_date,
    status,
    photo
)
VALUES
(1, 'Tìm thấy tai nghe Bluetooth',
 'Nhặt được tai nghe Bluetooth tại khu vực thư viện.',
 'electronics', 'Thư viện',
 '2026-12-01', 'open', 'sample.jpg'),

(1, 'Tìm thấy ví màu đen',
 'Ví màu đen được tìm thấy gần căn tin.',
 'wallet', 'Căn tin',
 '2026-12-02', 'open', 'sample.jpg'),

(1, 'Tìm thấy thẻ sinh viên',
 'Một thẻ sinh viên bị bỏ quên tại phòng học.',
 'documents', 'Phòng học A',
 '2026-12-03', 'open', 'sample.jpg'),

(1, 'Tìm thấy balo xanh',
 'Balo màu xanh được tìm thấy ở hành lang.',
 'clothing', 'Hành lang',
 '2026-12-04', 'open', 'sample.jpg'),

(1, 'Tìm thấy chuột máy tính',
 'Chuột máy tính được tìm thấy trong phòng thực hành.',
 'electronics', 'Phòng máy',
 '2026-12-05', 'open', 'sample.jpg'),

(1, 'Tìm thấy giấy tờ cá nhân',
 'Một số giấy tờ cá nhân bị bỏ quên.',
 'documents', 'Sân trường',
 '2026-12-06', 'open', 'sample.jpg'),

(1, 'Tìm thấy áo khoác',
 'Áo khoác được tìm thấy tại khu tự học.',
 'clothing', 'Khu tự học',
 '2026-12-07', 'open', 'sample.jpg'),

(1, 'Tìm thấy ví màu nâu',
 'Ví màu nâu được tìm thấy gần bãi giữ xe.',
 'wallet', 'Bãi giữ xe',
 '2026-12-08', 'open', 'sample.jpg'),

(1, 'Tìm thấy bình nước',
 'Bình nước cá nhân được tìm thấy trong lớp.',
 'other', 'Phòng học B',
 '2026-12-09', 'returned', 'sample.jpg'),

(1, 'Tìm thấy USB',
 'USB được tìm thấy tại phòng thực hành máy tính.',
 'electronics', 'Phòng thực hành',
 '2026-12-10', 'open', 'sample.jpg');
