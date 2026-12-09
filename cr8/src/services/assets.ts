const legacyAssetOrigin = 'https://cr8.dcism.org'

export const assetUrl = (path: string | null | undefined): string => {
  if (!path) return ''

  try {
    const url = new URL(path, window.location.origin)
    if (url.origin === window.location.origin || url.origin === legacyAssetOrigin) {
      return `${url.pathname}${url.search}${url.hash}`
    }
    return url.href
  } catch {
    return `/${path.replace(/^\/+/, '')}`
  }
}
