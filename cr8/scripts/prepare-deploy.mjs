import { cp, mkdir } from 'node:fs/promises'
import { dirname, resolve } from 'node:path'
import { fileURLToPath } from 'node:url'

const projectRoot = resolve(fileURLToPath(new URL('..', import.meta.url)))
const outputDirectory = resolve(projectRoot, 'dist')
const runtimeDirectories = [
  'api',
  'cr8images',
  'img',
  'uploads',
  'vendor/phpmailer',
]

for (const directory of runtimeDirectories) {
  const destination = resolve(outputDirectory, directory)
  await mkdir(dirname(destination), { recursive: true })
  await cp(resolve(projectRoot, directory), destination, { recursive: true })
}

console.log(`Apache deployment files prepared in ${outputDirectory}`)
