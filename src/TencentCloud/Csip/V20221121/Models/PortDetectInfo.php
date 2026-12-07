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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 端口探测信息
 *
 * @method string getHost() 获取<p>主机地址(ip或者域名)</p>
 * @method void setHost(string $Host) 设置<p>主机地址(ip或者域名)</p>
 * @method integer getPort() 获取<p>端口</p>
 * @method void setPort(integer $Port) 设置<p>端口</p>
 * @method string getProtocol() 获取<p>协议</p>
 * @method void setProtocol(string $Protocol) 设置<p>协议</p>
 * @method string getStatus() 获取<p>状态</p><p>枚举值：</p><ul><li>open： 开放</li><li>acl： 限制访问</li><li>close： 无法访问</li></ul>
 * @method void setStatus(string $Status) 设置<p>状态</p><p>枚举值：</p><ul><li>open： 开放</li><li>acl： 限制访问</li><li>close： 无法访问</li></ul>
 * @method string getUpdateTime() 获取<p>最近发现时间</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>最近发现时间</p>
 */
class PortDetectInfo extends AbstractModel
{
    /**
     * @var string <p>主机地址(ip或者域名)</p>
     */
    public $Host;

    /**
     * @var integer <p>端口</p>
     */
    public $Port;

    /**
     * @var string <p>协议</p>
     */
    public $Protocol;

    /**
     * @var string <p>状态</p><p>枚举值：</p><ul><li>open： 开放</li><li>acl： 限制访问</li><li>close： 无法访问</li></ul>
     */
    public $Status;

    /**
     * @var string <p>最近发现时间</p>
     */
    public $UpdateTime;

    /**
     * @param string $Host <p>主机地址(ip或者域名)</p>
     * @param integer $Port <p>端口</p>
     * @param string $Protocol <p>协议</p>
     * @param string $Status <p>状态</p><p>枚举值：</p><ul><li>open： 开放</li><li>acl： 限制访问</li><li>close： 无法访问</li></ul>
     * @param string $UpdateTime <p>最近发现时间</p>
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

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
