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
namespace TencentCloud\Trabbit\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 公网访问信息
 *
 * @method string getPublicAccessEndpoint() 获取<p>公网域名</p>
 * @method void setPublicAccessEndpoint(string $PublicAccessEndpoint) 设置<p>公网域名</p>
 * @method string getPublicDataStreamStatus() 获取<p>公网状态</p>
 * @method void setPublicDataStreamStatus(string $PublicDataStreamStatus) 设置<p>公网状态</p>
 * @method string getPublicClbId() 获取<p>公网CLB实例ID</p>
 * @method void setPublicClbId(string $PublicClbId) 设置<p>公网CLB实例ID</p>
 * @method string getTlsPublicClbId() 获取<p>tls端口绑定的clb</p>
 * @method void setTlsPublicClbId(string $TlsPublicClbId) 设置<p>tls端口绑定的clb</p>
 * @method string getTlsPublicAccessEndpoint() 获取<p>tls公网接入点</p>
 * @method void setTlsPublicAccessEndpoint(string $TlsPublicAccessEndpoint) 设置<p>tls公网接入点</p>
 * @method string getTlsPublicDataStreamStatus() 获取<p>tls公网接入点状态</p>
 * @method void setTlsPublicDataStreamStatus(string $TlsPublicDataStreamStatus) 设置<p>tls公网接入点状态</p>
 */
class RabbitMQServerlessAccessInfo extends AbstractModel
{
    /**
     * @var string <p>公网域名</p>
     */
    public $PublicAccessEndpoint;

    /**
     * @var string <p>公网状态</p>
     */
    public $PublicDataStreamStatus;

    /**
     * @var string <p>公网CLB实例ID</p>
     */
    public $PublicClbId;

    /**
     * @var string <p>tls端口绑定的clb</p>
     */
    public $TlsPublicClbId;

    /**
     * @var string <p>tls公网接入点</p>
     */
    public $TlsPublicAccessEndpoint;

    /**
     * @var string <p>tls公网接入点状态</p>
     */
    public $TlsPublicDataStreamStatus;

    /**
     * @param string $PublicAccessEndpoint <p>公网域名</p>
     * @param string $PublicDataStreamStatus <p>公网状态</p>
     * @param string $PublicClbId <p>公网CLB实例ID</p>
     * @param string $TlsPublicClbId <p>tls端口绑定的clb</p>
     * @param string $TlsPublicAccessEndpoint <p>tls公网接入点</p>
     * @param string $TlsPublicDataStreamStatus <p>tls公网接入点状态</p>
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
        if (array_key_exists("PublicAccessEndpoint",$param) and $param["PublicAccessEndpoint"] !== null) {
            $this->PublicAccessEndpoint = $param["PublicAccessEndpoint"];
        }

        if (array_key_exists("PublicDataStreamStatus",$param) and $param["PublicDataStreamStatus"] !== null) {
            $this->PublicDataStreamStatus = $param["PublicDataStreamStatus"];
        }

        if (array_key_exists("PublicClbId",$param) and $param["PublicClbId"] !== null) {
            $this->PublicClbId = $param["PublicClbId"];
        }

        if (array_key_exists("TlsPublicClbId",$param) and $param["TlsPublicClbId"] !== null) {
            $this->TlsPublicClbId = $param["TlsPublicClbId"];
        }

        if (array_key_exists("TlsPublicAccessEndpoint",$param) and $param["TlsPublicAccessEndpoint"] !== null) {
            $this->TlsPublicAccessEndpoint = $param["TlsPublicAccessEndpoint"];
        }

        if (array_key_exists("TlsPublicDataStreamStatus",$param) and $param["TlsPublicDataStreamStatus"] !== null) {
            $this->TlsPublicDataStreamStatus = $param["TlsPublicDataStreamStatus"];
        }
    }
}
