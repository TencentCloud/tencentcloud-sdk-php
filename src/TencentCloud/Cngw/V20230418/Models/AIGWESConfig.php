<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ES的配置
 *
 * @method string getHost() 获取<p>ip地址</p>
 * @method void setHost(string $Host) 设置<p>ip地址</p>
 * @method integer getPort() 获取<p>端口</p>
 * @method void setPort(integer $Port) 设置<p>端口</p>
 * @method string getUsername() 获取<p>ES用户名</p>
 * @method void setUsername(string $Username) 设置<p>ES用户名</p>
 * @method string getPassword() 获取<p>ES密码</p>
 * @method void setPassword(string $Password) 设置<p>ES密码</p>
 * @method string getModelId() 获取<p>ES推理模型Id</p>
 * @method void setModelId(string $ModelId) 设置<p>ES推理模型Id</p>
 * @method string getESConfigId() 获取<p>ES 配置ID</p>
 * @method void setESConfigId(string $ESConfigId) 设置<p>ES 配置ID</p>
 * @method string getESConfigName() 获取<p>ES 配置名称</p>
 * @method void setESConfigName(string $ESConfigName) 设置<p>ES 配置名称</p>
 */
class AIGWESConfig extends AbstractModel
{
    /**
     * @var string <p>ip地址</p>
     */
    public $Host;

    /**
     * @var integer <p>端口</p>
     */
    public $Port;

    /**
     * @var string <p>ES用户名</p>
     */
    public $Username;

    /**
     * @var string <p>ES密码</p>
     */
    public $Password;

    /**
     * @var string <p>ES推理模型Id</p>
     */
    public $ModelId;

    /**
     * @var string <p>ES 配置ID</p>
     */
    public $ESConfigId;

    /**
     * @var string <p>ES 配置名称</p>
     */
    public $ESConfigName;

    /**
     * @param string $Host <p>ip地址</p>
     * @param integer $Port <p>端口</p>
     * @param string $Username <p>ES用户名</p>
     * @param string $Password <p>ES密码</p>
     * @param string $ModelId <p>ES推理模型Id</p>
     * @param string $ESConfigId <p>ES 配置ID</p>
     * @param string $ESConfigName <p>ES 配置名称</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("Username",$param) and $param["Username"] !== null) {
            $this->Username = $param["Username"];
        }

        if (array_key_exists("Password",$param) and $param["Password"] !== null) {
            $this->Password = $param["Password"];
        }

        if (array_key_exists("ModelId",$param) and $param["ModelId"] !== null) {
            $this->ModelId = $param["ModelId"];
        }

        if (array_key_exists("ESConfigId",$param) and $param["ESConfigId"] !== null) {
            $this->ESConfigId = $param["ESConfigId"];
        }

        if (array_key_exists("ESConfigName",$param) and $param["ESConfigName"] !== null) {
            $this->ESConfigName = $param["ESConfigName"];
        }
    }
}
