export default function Field({ label, name, type = 'text', placeholder = '' }) {
  return <label className="admin-form-field">{label}<input name={name} type={type} placeholder={placeholder || label} /></label>
}
