import React, { useState, useMemo } from "react";
import ReactDOM from "react-dom";

const GROUPS = [
  {
    title: "Nhu cầu sử dụng",
    key: "usage",
    options: ["Chơi game", "Pin trâu", "Dung lượng lớn", "Cấu hình cao", "Mỏng nhẹ", "Chụp ảnh đẹp", "Nhỏ gọn, dễ cầm nắm", "Livestream"],
  },
  {
    title: "Chip xử lí",
    key: "chip",
    options: ["Snapdragon", "Apple A", "Mediatek Dimensity", "Mediatek Helio", "Exynos", "Unisoc"],
  },
  {
    title: "Loại điện thoại",
    key: "type",
    options: ["iPhone (iOS)", "Android", "Điện thoại phổ thông"],
  },
  {
    title: "Dung lượng RAM",
    key: "ram",
    options: ["Dưới 3 GB", "3 GB", "4 GB", "6 GB", "8 GB", "12 GB", "16 GB"],
  },
  {
    title: "Bộ nhớ trong",
    key: "storage",
    options: ["Dưới 64 GB", "64 GB", "128 GB", "256 GB", "512 GB", "1 TB", "2 TB"],
  },
  {
    title: "Tính năng đặc biệt",
    key: "features",
    options: ["Sạc không dây", "Bảo mật vân tay", "Nhận diện khuôn mặt", "Kháng nước, kháng bụi", "Hỗ trợ 5G", "Điện thoại AI", "Đi kèm bút cảm ứng"],
  },
  {
    title: "Tính năng camera",
    key: "camera",
    options: ["Chụp xóa phông", "Chụp góc rộng"],
  },
  {
    title: "Tần số quét",
    key: "refresh",
    options: ["60Hz", "90Hz", "120Hz"],
  },
  {
    title: "Kiểu màn hình",
    key: "screen",
    options: ["Tai thỏ"],
  },
];

// Giả lập số lượng sản phẩm khớp với mỗi lựa chọn, chỉ để demo con số "Xem kết quả" thay đổi
const BASE_COUNT = 128;

function Chip({ label, selected, onClick }) {
  return (
    <button
      type="button"
      onClick={onClick}
      aria-pressed={selected}
      style={{
        padding: "8px 16px",
        borderRadius: 999,
        border: selected ? "1.5px solid #2f6f5e" : "1.5px solid #dfe3e0",
        background: selected ? "#e8f3ef" : "#ffffff",
        color: selected ? "#1f5745" : "#3a3f3d",
        fontSize: 13.5,
        fontWeight: selected ? 600 : 500,
        cursor: "pointer",
        transition: "all 0.15s ease",
        whiteSpace: "nowrap",
        lineHeight: 1.2,
      }}
      onMouseEnter={(e) => {
        if (!selected) e.currentTarget.style.borderColor = "#b7c4bd";
      }}
      onMouseLeave={(e) => {
        if (!selected) e.currentTarget.style.borderColor = "#dfe3e0";
      }}
    >
      {label}
    </button>
  );
}

export default function PhoneFilter() {
  const [isOpen, setIsOpen] = useState(false);
  const [selected, setSelected] = useState({});
  const [showResultMsg, setShowResultMsg] = useState(false);

  const selectedCount = useMemo(
    () => Object.values(selected).reduce((sum, arr) => sum + (arr ? arr.length : 0), 0),
    [selected]
  );

  const estimatedResults = useMemo(() => {
    return Math.max(3, BASE_COUNT - selectedCount * 14);
  }, [selectedCount]);

  const toggleOption = (groupKey, option) => {
    setShowResultMsg(false);
    setSelected((prev) => {
      const current = prev[groupKey] || [];
      const next = current.includes(option)
        ? current.filter((o) => o !== option)
        : [...current, option];
      return { ...prev, [groupKey]: next };
    });
  };

  const clearAll = () => {
    setSelected({});
    setShowResultMsg(false);
  };

  const handleClose = () => {
    setIsOpen(false);
  };

  const filterPanelTarget = typeof document !== "undefined" ? document.getElementById("phone-filter-panel-target") : null;

  const panelContent = (
    <div
      style={{
        fontFamily:
          "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif",
        background: "#fafbfa",
        borderRadius: 16,
        padding: "24px 28px 20px",
        margin: "12px 0 24px",
        border: "1px solid #eceeec",
        boxShadow: "0 4px 20px rgba(0,0,0,0.04)",
      }}
    >
      <div
        style={{
          display: "flex",
          justifyContent: "space-between",
          alignItems: "center",
          marginBottom: 18,
        }}
      >
        <h2 style={{ margin: 0, fontSize: 17, fontWeight: 700, color: "#1c211f" }}>
          Bộ lọc điện thoại
        </h2>
        {selectedCount > 0 && (
          <button
            onClick={clearAll}
            style={{
              border: "none",
              background: "transparent",
              color: "#8a908d",
              fontSize: 13,
              cursor: "pointer",
              textDecoration: "underline",
            }}
          >
            Xóa tất cả ({selectedCount})
          </button>
        )}
      </div>

      <div
        style={{
          display: "grid",
          gridTemplateColumns: "repeat(auto-fit, minmax(240px, 1fr))",
          columnGap: 40,
          rowGap: 28,
        }}
      >
        {GROUPS.map((group) => (
          <div key={group.key}>
            <div
              style={{
                fontSize: 13.5,
                fontWeight: 600,
                color: "#1c211f",
                marginBottom: 12,
              }}
            >
              {group.title}
            </div>
            <div style={{ display: "flex", flexWrap: "wrap", gap: 10 }}>
              {group.options.map((opt) => (
                <Chip
                  key={opt}
                  label={opt}
                  selected={(selected[group.key] || []).includes(opt)}
                  onClick={() => toggleOption(group.key, opt)}
                />
              ))}
            </div>
          </div>
        ))}
      </div>

      <div
        style={{
          marginTop: 32,
          paddingTop: 18,
          borderTop: "1px solid #eceeec",
          display: "flex",
          justifyContent: "flex-end",
          gap: 12,
        }}
      >
        <button
          onClick={handleClose}
          style={{
            padding: "10px 26px",
            borderRadius: 10,
            border: "1.5px solid #dfe3e0",
            background: "#ffffff",
            color: "#3a3f3d",
            fontWeight: 600,
            fontSize: 14,
            cursor: "pointer",
          }}
        >
          Đóng
        </button>
        <button
          onClick={() => setShowResultMsg(true)}
          style={{
            padding: "10px 26px",
            borderRadius: 10,
            border: "none",
            background: "#e8887c",
            color: "#fff",
            fontWeight: 700,
            fontSize: 14,
            cursor: "pointer",
          }}
        >
          Xem kết quả
        </button>
      </div>

      {showResultMsg && (
        <div
          style={{
            marginTop: 16,
            padding: "12px 16px",
            borderRadius: 10,
            background: "#f2f6f4",
            color: "#2f4a41",
            fontSize: 13.5,
          }}
        >
          Đã áp dụng {selectedCount} bộ lọc — tìm thấy khoảng{" "}
          <strong>{estimatedResults}</strong> điện thoại phù hợp.
          <div style={{ marginTop: 4, color: "#5c6864" }}>
            (Số liệu chỉ mang tính minh họa cho demo)
          </div>
        </div>
      )}
    </div>
  );

  return (
    <>
      <button
        type="button"
        onClick={() => setIsOpen(!isOpen)}
        style={{
          display: "inline-flex",
          alignItems: "center",
          gap: 8,
          minHeight: 42,
          padding: "0 18px",
          borderRadius: 11,
          border: isOpen ? "1.5px solid #2f6f5e" : "1px solid #e7edf5",
          background: isOpen ? "#e8f3ef" : "#ffffff",
          color: isOpen ? "#1f5745" : "#334155",
          fontWeight: 600,
          fontSize: 13,
          cursor: "pointer",
          transition: "all 0.15s ease",
          whiteSpace: "nowrap",
        }}
      >
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
          <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
        </svg>
        <span>{isOpen ? "Ẩn bộ lọc" : "Bộ lọc"} {selectedCount > 0 ? `(${selectedCount})` : ""}</span>
        <span style={{ fontSize: 11, marginLeft: 2 }}>{isOpen ? "▲" : "▼"}</span>
      </button>

      {isOpen && (filterPanelTarget && ReactDOM.createPortal ? ReactDOM.createPortal(panelContent, filterPanelTarget) : panelContent)}
    </>
  );
}
