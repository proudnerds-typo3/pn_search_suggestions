import Notification from '@typo3/backend/notification.js'
import { lll } from '@typo3/core/lit-helper.js'

/**
 * Highlights result records with broken links in the List module and shows one
 * persistent warning. The rows are marked server-side by MarkBrokenLinkRecordListener.
 */
class BrokenLinkNotifier {
  constructor() {
    this.run()
  }

  /**
   * @returns {void}
   */
  run() {
    const brokenRows = document.querySelectorAll('[data-tx-searchsuggestions-broken-link]')
    if (brokenRows.length === 0) {
      return
    }

    brokenRows.forEach((span) => {
      span.closest('tr')?.classList.add('danger')
    })

    Notification.warning(
      lll('brokenLink.notification.title'),
      lll('brokenLink.notification.message', brokenRows.length),
      0
    )
  }
}

export default new BrokenLinkNotifier()
