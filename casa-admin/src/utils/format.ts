export function formatPrice(amount: number, currency = 'EUR'): string {
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency, minimumFractionDigits: 2 }).format(amount)
}

export function formatDate(date: string): string {
  return new Intl.DateTimeFormat('fr-FR', { day: 'numeric', month: 'short', year: 'numeric' }).format(new Date(date))
}

export function formatDateTime(date: string): string {
  return new Intl.DateTimeFormat('fr-FR', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }).format(new Date(date))
}

export const orderStatusLabel: Record<string, string> = {
  pending: 'En attente', confirmed: 'Confirmée', processing: 'En préparation',
  shipped: 'Expédiée', delivered: 'Livrée', cancelled: 'Annulée', refunded: 'Remboursée',
}

export const orderStatusVariant: Record<string, string> = {
  pending: 'warning', confirmed: 'info', processing: 'info',
  shipped: 'accent', delivered: 'success', cancelled: 'danger', refunded: 'default',
}

export const paymentStatusLabel: Record<string, string> = {
  pending: 'En attente', paid: 'Payée', failed: 'Échoué', refunded: 'Remboursé',
}

export const paymentStatusVariant: Record<string, string> = {
  pending: 'warning', paid: 'success', failed: 'danger', refunded: 'default',
}
