import Notification from '@typo3/backend/notification.js'

class BrokenLinkNotifier {
  constructor() {
    this.run()
  }

  run() {
    const brokenRows = document.querySelectorAll('[data-tx-searchsuggestions-broken-link]')
    if (brokenRows.length === 0) {
      return
    }

    brokenRows.forEach((span) => {
      span.closest('tr')?.classList.add('danger')
    })

    Notification.warning(
      'Broken links detected',
      `${brokenRows.length} search result record(s) contain broken links.`,
      0
    )
  }
}

export default new BrokenLinkNotifier()
