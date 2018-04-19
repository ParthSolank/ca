import React from 'react'
import {
    Button, Divider, Dimmer, Form, Grid, Header, Icon, Loader, Message, Segment, Container
} from 'semantic-ui-react'
import { browserHistory } from 'react-router'
import {Link, Redirect} from 'react-router-dom'
import PageHeader from '../../common/pageHeader'
import * as DocumentService from '../../services/documentService'
import Validator from 'ree-validate'

class Page extends React.Component {
    constructor(props) {
        super(props);
		
		this.validator = new Validator({
            name: 'required',
            document_type: 'required',
        });

        this.state = {
            fields: {
                name: '',
                document_type: '',
            },
            responseError: {
                isError: false,
                code: '',
                text: ''
            },
			id: this.props.match.params.id,
            isLoading: false,
            isRedirect: false,
            errors: this.validator.errors
        };
        this.handleChange = this.handleChange.bind(this);
        this.handleSubmit = this.handleSubmit.bind(this);
		
		if (this.state.id) {
			this.featchData(this.state.id);
		}
    }
	
	featchData(id) {
		this.props.dispatch(DocumentService.featchData(id))
		.then((response) => {
				this.setState({
					fields: {
						name: response.data.name,
						document_type: response.data.document_type,
					},
                });
		})
		.catch(({error}) => {
			if(error == 'invalid_data'){
				this.props.history.push('/dashboard');
			}
		})
	}
	
	handleChange(event) {
        const name = event.target.name;
        const value = event.target.value;

        const {fields} = this.state;
        fields[name] = value;
        this.validator.validate(name, value)
            .then(() => {
                const {errors} = this.validator;
                this.setState({errors, fields})
            })
    }

    handleSubmit(event) {
        event.preventDefault();
        const {fields} = this.state;
        this.validator.validateAll(fields)
            .then(success => {
                if (success) {
                    this.setState({
                        isLoading: true
                    });
                    this.submit(fields);
                } else {
					const {errors} = this.validator;
					this.setState({errors, fields})
				}
            });
    }

    submit(fields) {
		if (this.state.id) {
			this.props.dispatch(DocumentService.update(fields, this.state.id))
			.then((response) => {
				this.setState({
					isRedirect: true
				});
			})
            .catch(({error, statusCode}) => {
                const responseError = {
                    isError: true,
                    code: statusCode,
                    text: error
                };
                this.setState({responseError});
                this.setState({
                    isLoading: false
                });
            })
		} else {
			this.props.dispatch(DocumentService.store(fields))
			.then((response) => {
				this.setState({
					isRedirect: true
				});
			})
            .catch(({error, statusCode}) => {
                const responseError = {
                    isError: true,
                    code: statusCode,
                    text: error
                };
                this.setState({responseError});
                this.setState({
                    isLoading: false
                });
            })
		}

    }
	
	componentDidMount(){
        this.setState({
            isLoading: false
        });
    }

    render() {
		if(this.state.isRedirect){
			return (
                <Redirect to='/dashboard'/>
            )
		}
		const {errors} = this.state;
        return (
            <div>
                <PageHeader heading="Document"/>
				<div className="course-tour">
				<Container className="step-container">
                            <Grid columns={1} padded="horizontally">
                                <Grid.Row>
                                    <Grid.Column>
										<Header as='h3' block>Upload your document here.</Header>
										<Segment className='page-loader' style={{display: this.state.isLoading ? 'block' : 'none'}}>
                    <Dimmer active inverted>
                        <Loader size='large'>Loading...</Loader>
                    </Dimmer>
                </Segment>
				
				{this.state.responseError.isError && <Message negative>
                            <Message.Content>
                                {this.state.responseError.text}
                            </Message.Content>
                        </Message>}
                            <Form>
								<Form.Input fluid label='Document Name' name='name' placeholder='Document Name' value={this.state.fields.name} onChange={this.handleChange} error={errors.has('name')} />
								{errors.has('name') && <Header size='tiny' className='custom-error' color='red'>
                                    {errors.first('name')}
                                </Header>}
								
								<div className="field">
									<label>Document Type</label>
									<select name='document_type' onChange={this.handleChange} value={this.state.fields.document_type}>
										<option value="">Select</option>
										<option value="Purchase Bill">Purchase Bill</option>
										<option value="Sales Bill">Sales Bill</option>
										<option value="Expense Bill">Expense Bill</option>
										<option value="Deposit Slip">Deposit Slip</option>
										<option value="Payment">Payment</option>
										<option value="Others">Others</option>
									</select>
								</div>
								{errors.has('document_type') && <Header size='tiny' className='custom-error' color='red'>
                                    {errors.first('document_type')}
                                </Header>}
                                <Button positive onClick={this.handleSubmit}>{this.state.id ? 'Update' : 'Submit'}</Button>
								<Button negative as={Link} to="/dashboard" floated='right'>Back</Button>
							</Form>
                                    </Grid.Column>
                                </Grid.Row>
                            </Grid>
                    </Container>
				</div>
            </div>
        );
    }
}

export default Page;