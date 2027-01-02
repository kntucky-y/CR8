import { Link } from 'react-router-dom'

const Footer = () => {
  return (
    <footer className="bg-dark-purple text-white py-12 mt-16">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <div>
            <img src="/img/cr8-logo.png" alt="CR8 Logo" className="w-20 mb-4" />
            <p className="text-sm text-gray-300">
              Supporting local artists and creative minds through a platform that showcases their unique products.
            </p>
          </div>
          
          <div>
            <h3 className="font-lilita text-xl mb-4">Quick Links</h3>
            <ul className="space-y-2">
              <li>
                <Link to="/shop" className="text-gray-300 hover:text-light-purple transition-colors">
                  Shop
                </Link>
              </li>
              <li>
                <Link to="/artist-application" className="text-gray-300 hover:text-light-purple transition-colors">
                  Become an Artist
                </Link>
              </li>
              <li>
                <Link to="/contact" className="text-gray-300 hover:text-light-purple transition-colors">
                  Contact Us
                </Link>
              </li>
            </ul>
          </div>
          
          <div>
            <h3 className="font-lilita text-xl mb-4">Contact</h3>
            <ul className="space-y-2 text-gray-300">
              <li>Email: support@cr8.com</li>
              <li>Phone: (123) 456-7890</li>
              <li>Location: Manila, Philippines</li>
            </ul>
          </div>

          <div>
            <h3 className="font-lilita text-xl mb-4">Built by</h3>
            <p className="text-sm text-gray-300 mb-4">kntucky-y, a student in Cebu. A coffee says thanks.</p>
            <a
              href="https://ko-fi.com/kntucky"
              target="_blank"
              rel="noopener noreferrer"
              className="group inline-flex min-h-12 items-center gap-2 rounded-full bg-bg-color px-6 font-lilita text-lg text-darkest-purple transition duration-200 hover:-translate-y-0.5 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white active:scale-[0.98] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
            >
              <svg viewBox="0 0 24 24" className="h-5 w-5 transition-transform duration-300 group-hover:-translate-y-0.5 motion-reduce:transition-none" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M6 2v2M10 2v2M14 2v2" />
                <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1" />
              </svg>
              Support the maker
              <span className="sr-only"> on Ko-fi (opens in a new tab)</span>
            </a>
          </div>
        </div>
        
        <div className="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-400">
          <p>&copy; {new Date().getFullYear()} CR8. All rights reserved.</p>
        </div>
      </div>
    </footer>
  )
}

export default Footer
