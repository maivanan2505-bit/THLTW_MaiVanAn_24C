import Field from './Field'

export default function DemoForm({ title = 'Bieu mau demo', fields = ['Ten', 'Mo ta'] }) {
  return <section className="admin-panel"><h2>{title}</h2><form className="admin-form">{fields.map((label) => <Field key={label} label={label} name={label.toLowerCase().replaceAll(' ', '_')} />)}<button className="admin-button" type="button">Luu thong tin</button></form></section>
}
