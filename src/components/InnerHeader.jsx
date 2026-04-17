import { Link } from "react-router-dom";
import { PUBLIC_URL } from "../constants";
import { useLocation, useNavigate } from "react-router-dom";

function InnerHeader() {
  const navigate = useNavigate();
  const location = useLocation();
  const isHomePage = location.pathname === "/home";
  const isAboutPage = location.pathname === "/about";
  const closeOffcanvasAndNavigate = (path) => {
    const offcanvasEl = document.getElementById("offcanvasNavbar");
    if (offcanvasEl && window.bootstrap?.Offcanvas) {
      const instance = window.bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
      const handleHidden = () => {
        offcanvasEl.removeEventListener("hidden.bs.offcanvas", handleHidden);
        navigate(path);
      };
      offcanvasEl.addEventListener("hidden.bs.offcanvas", handleHidden);
      instance.hide();
      return;
    }
    navigate(path);
  };

  return (
    <>
      <header>
        <nav className="navbar navbar-expand-lg bg-body-tertiary py-1">
          <div className="container flex-grow-1 gap-lg-3">
            <Link to="/home" className="navbar-brand fw-bold logo">
              <img className="img-fluid" src={PUBLIC_URL + "/svg/logo.svg"} alt="logo" />
            </Link>

            <ul className="navbar-nav d-none d-lg-flex flex-row gap-lg-3">
              <li className="nav-item">
                <Link className={`nav-link ${isHomePage ? "active" : ""}`} to="/home">Home</Link>
              </li>
              <li className="nav-item">
                <Link className={`nav-link ${isAboutPage ? "active" : ""}`} to="/about">About</Link>
              </li>
            </ul>

            <div className="d-flex gap-2">
              <button className="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalLogOut">
                Logout
              </button>

              <button
                className="navbar-toggler shadow-none border-0"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasNavbar"
                aria-controls="offcanvasNavbar"
                aria-label="Toggle navigation"
              >
                <span className="navbar-toggler-icon"></span>
              </button>
            </div>
          </div>
        </nav>
      </header>

      <div className="modal fade" id="exampleModalLogOut" tabIndex="-1" aria-labelledby="exampleModalLogOutLabel" aria-hidden="true">
        <div className="modal-dialog">
          <div className="modal-content">
            <div className="modal-header">
              <h1 className="modal-title fs-5" id="exampleModalLogOutLabel">Logout</h1>
              <button type="button" className="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div className="modal-body">
              <p className="text-center mt-3 mb-0">
                Are you sure you want to logout?
              </p>
              <button onClick={() => navigate("/")} type="button" className="btn btn-primary w-100 mt-3" data-bs-dismiss="modal">
                Logout
              </button>
            </div>
          </div>
        </div>
      </div>

      <div
        className="offcanvas offcanvas-end"
        tabIndex="-1"
        id="offcanvasNavbar"
        aria-labelledby="offcanvasNavbarLabel"
      >
        <div className="offcanvas-header border-bottom">
          <Link
            to="/home"
            className="navbar-brand fw-bold logo"
            onClick={(e) => {
              e.preventDefault();
              closeOffcanvasAndNavigate("/home");
            }}
          >
            <img className="img-fluid" src={PUBLIC_URL + "/svg/logo.svg"} alt="logo" />
          </Link>

          <button
            type="button"
            className="btn-close shadow-none"
            data-bs-dismiss="offcanvas"
            aria-label="Close"
          ></button>
        </div>
        <div className="offcanvas-body">
          <ul className="navbar-nav justify-content-center flex-grow-1 gap-lg-3">
            <li className="nav-item">
              <Link
                to="/home"
                className={`nav-link ${isHomePage ? "active" : ""}`}
                onClick={(e) => {
                  e.preventDefault();
                  closeOffcanvasAndNavigate("/home");
                }}
              >
                Home
              </Link>
            </li>
            <li className="nav-item">
              <Link
                to="/about"
                className={`nav-link ${isAboutPage ? "active" : ""}`}
                onClick={(e) => {
                  e.preventDefault();
                  closeOffcanvasAndNavigate("/about");
                }}
              >
                About
              </Link>
            </li>
          </ul>
        </div>
      </div>
    </>
  );
}

export default InnerHeader;
