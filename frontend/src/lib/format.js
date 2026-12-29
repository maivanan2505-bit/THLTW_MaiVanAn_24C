export const formatMoney = (value) => new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND', maximumFractionDigits: 0 }).format(Number(value || 0))
export const formatDate = (value) => new Intl.DateTimeFormat('vi-VN').format(new Date(value))
