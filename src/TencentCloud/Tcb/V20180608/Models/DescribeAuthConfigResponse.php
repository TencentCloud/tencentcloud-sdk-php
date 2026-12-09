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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAuthConfig返回参数结构体
 *
 * @method AuthConfig getConfig() 获取<p>认证配置对象;敏感字段回读为<strong>**</strong>。字段详见 AuthConfig 数据结构。</p>
 * @method void setConfig(AuthConfig $Config) 设置<p>认证配置对象;敏感字段回读为<strong>**</strong>。字段详见 AuthConfig 数据结构。</p>
 * @method integer getVersion() 获取<p>当前配置版本号(用于乐观锁)</p>
 * @method void setVersion(integer $Version) 设置<p>当前配置版本号(用于乐观锁)</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeAuthConfigResponse extends AbstractModel
{
    /**
     * @var AuthConfig <p>认证配置对象;敏感字段回读为<strong>**</strong>。字段详见 AuthConfig 数据结构。</p>
     */
    public $Config;

    /**
     * @var integer <p>当前配置版本号(用于乐观锁)</p>
     */
    public $Version;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param AuthConfig $Config <p>认证配置对象;敏感字段回读为<strong>**</strong>。字段详见 AuthConfig 数据结构。</p>
     * @param integer $Version <p>当前配置版本号(用于乐观锁)</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("Config",$param) and $param["Config"] !== null) {
            $this->Config = new AuthConfig();
            $this->Config->deserialize($param["Config"]);
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
