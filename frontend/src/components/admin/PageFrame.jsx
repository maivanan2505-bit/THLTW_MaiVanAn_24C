export function PageFrame({ title, description, action, children }) {
  return <section className="admin-content"><div className="admin-title"><div><h1>{title}</h1><p>{description}</p></div>{action && <button className="admin-button">{action}</button>}</div>{children}</section>
}

export function AdminTable({ headers, rows }) {
  return <div className="admin-panel"><table className="admin-table"><thead><tr>{headers.map((x) => <th key={x}>{x}</th>)}</tr></thead><tbody>{rows.map((row, i) => <tr key={i}>{row.map((cell, j) => <td key={j}>{cell}</td>)}</tr>)}</tbody></table></div>
}
