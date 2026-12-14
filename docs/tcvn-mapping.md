# TCVN 11930:2017 · 14/12/2026

Trích từ lượt chạy PHP gốc. [Trích log và kết quả](../proof/observations.txt). Phạm vi minh họa trong lab.

| Điều khoản | Cấu hình | Ảnh | Giới hạn |
|---|---|---|---|
| **6.2.1.5(a); 7.2.1.5(a)** — Phòng chống xâm nhập | CrowdSec đọc log Nginx, phát hiện brute force hoặc probing; Nginx bouncer chặn IP có decision. |[05](../proof/05.jpg) · [06](../proof/06.jpg)| Chỉ minh họa bảo vệ HTTP trong lab. Không gồm cập nhật rule định kỳ hoặc toàn hệ thống. |
| **6.2.1.2(b); 7.2.1.2(b)** — Kiểm soát truy cập theo dịch vụ, ứng dụng | Bouncer áp dụng decision trên dịch vụ web của lab. |[05](../proof/05.jpg) · [06](../proof/06.jpg)| Chỉ liên hệ kiểm soát dịch vụ HTTP. Không chứng minh mọi dịch vụ hoặc vùng mạng. |
| **6.2.3.3(a); 7.2.3.3(a)** — Ghi nhật ký ứng dụng | Nginx ghi request và lỗi. CrowdSec nhận log. |[05](../proof/05.jpg) · [08](../proof/08.jpg)| Chỉ chứng minh sự kiện có trong log. Không chứng minh thời hạn lưu hoặc lưu tập trung. |
| **6.1.5.4(d); 7.1.5.6(c,h); 7.1.5.8(d)** — Gửi log, theo dõi, phát hiện và cảnh báo sự cố | CrowdSec nhận log Nginx, tạo alert; nhóm kiểm tra IP, decision, log và kết quả chặn. |[05](../proof/05.jpg) · [08](../proof/08.jpg)| Chỉ minh họa quy trình trong lab. Không chứng minh chính sách tổ chức, phối hợp sự cố hoặc đồng bộ giờ theo 7.1.5.6(g). |
