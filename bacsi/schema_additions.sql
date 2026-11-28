ALTER TABLE PHIEU_KHAM
  ADD COLUMN IF NOT EXISTS ngay_cu DATETIME NULL,            -- giờ khám cũ trước khi đổi lịch
  ADD COLUMN IF NOT EXISTS phong INT NULL,                    -- số phòng khám
  ADD COLUMN IF NOT EXISTS trieu_chung VARCHAR(255) NULL,
  ADD COLUMN IF NOT EXISTS chan_doan VARCHAR(255) NULL,
  ADD COLUMN IF NOT EXISTS ghi_chu VARCHAR(300) NULL,         -- ghi chú khám hoặc lý do huỷ
  ADD COLUMN IF NOT EXISTS trang_thai VARCHAR(20) NOT NULL DEFAULT 'cho_kham';  -- cho_kham | da_kham | da_huy
