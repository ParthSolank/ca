import React from 'react'
import { NavLink, Link } from 'react-router-dom'
import PropTypes from 'prop-types'
import {
    Button,
    Container,
    Dropdown,
    Divider,
    Image,
    Menu,
    Segment,
    Icon,
    Label
} from 'semantic-ui-react';
import * as actions from '../../store/actions'
import * as ChatService from '../../services/chatService'


class Page extends React.Component {
    constructor(props) {
        super(props);
        this.handleLogout = this.handleLogout.bind(this);
    }

    handleLogout() {
        event.preventDefault();
        this.props.dispatch(actions.authLogout());
        clearInterval(this.chat);
    }

    componentDidMount() {
        if (this.props.isAuthenticated) {
            this.chat = setInterval(() => {
                this.props.dispatch(ChatService.chatCount())
            }, 5000);
        }
    }

    componentWillUnmount() {
        clearInterval(this.chat);
    }

    render() {
        this.avatar = (
            <span>
                {this.props.userName}
            </span>
        );
        return (
            <div>
                <div className="mobile-only mobile-navbar">
                    <Segment inverted>
                        <Menu size="large" inverted secondary>
                            <Menu.Item as={Link} to="/" className="logo" replace>
                                <img
                                    src={require('../../../images/theme/infotiq-logo.png')} alt="infoTiq" />
                            </Menu.Item>
                            <Menu.Menu position="right">
                                <Menu.Item>
                                    <Dropdown icon="bars" className="collapsible-menu">
                                        <Dropdown.Menu className='bounceIn animated'>
                                            {this.props.isAuthenticated
                                                ?
                                                <Dropdown.Item onClick={this.handleLogout} text="logout" icon='sign out'
                                                    key='logout' />
                                                :
                                                <div>
                                                    <Dropdown.Item as={NavLink} to="/login" text="login" />
                                                </div>
                                            }
                                        </Dropdown.Menu>
                                    </Dropdown>
                                </Menu.Item>
                            </Menu.Menu>
                        </Menu>
                    </Segment>
                </div>
                <div className="desktop-only navbar">
                    <Segment inverted style={{ marginBottom: '0', borderRadius: '0', padding: '1em 0em' }}>
                        <Menu inverted pointing secondary size='large'>
                            <Container>
                                <Menu.Item as={Link} to="/" className="logo" replace><img
                                    src={require('../../../images/theme/infotiq-logo.png')} alt="infoTiq" /></Menu.Item>
                                <Menu.Item as={NavLink} to="/dashboard">Dashboard</Menu.Item>
                                <Menu.Menu position='right'>
                                    {this.props.isAuthenticated
                                        ?
                                        <div>
                                            {this.props.chatCount > 0 && <Button as='div' labelPosition='right'>
                                                <Button as={Link} to='/message' color='red'>
                                                    <Icon name='envelope' />
                                                    Message
                                                </Button>
                                                <Label as={Link} to='/message' basic color='red' pointing='left'>{this.props.chatCount}</Label>
                                            </Button>}
                                            <Dropdown trigger={this.avatar} pointing='top right' className='user-dropdown'>
                                                <Dropdown.Menu className='bounceIn animated'>
                                                    <Dropdown.Item
                                                        text={"Signed in as " + this.props.userName}
                                                        disabled key='user' />
                                                    <Dropdown.Item onClick={this.handleLogout} text="logout" icon='sign out'
                                                        key='logout' />
                                                </Dropdown.Menu>
                                            </Dropdown>
                                        </div>
                                        : <Button.Group>
                                            <Button as={Link} to="/login" replace positive compact
                                                style={{ lineHeight: '2em' }}>Login</Button>

                                        </Button.Group>
                                    }
                                </Menu.Menu>
                            </Container>
                        </Menu>
                    </Segment>
                </div>
            </div>
        );
    }
}

Page.propTypes = {
    dispatch: PropTypes.func.isRequired,
};

export default Page;