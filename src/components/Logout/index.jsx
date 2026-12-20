import LogoutIcon from '../../images/logout.svg?react';

import resetToken from '../../utils/logout';

import './styles.scss';

const Logout = function() {
  return (
    <button className="logout" onClick={resetToken}>
      <LogoutIcon />
    </button>
  );
}

export default Logout;