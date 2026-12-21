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
namespace TencentCloud\Workbuddyenterprise\V20260709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyAgentSession返回参数结构体
 *
 * @method string getSessionId() 获取会话 ID
 * @method void setSessionId(string $SessionId) 设置会话 ID
 * @method string getSessionName() 获取修改后的会话名称（已去除首尾空白）；只改配置时回显会话当前名称
 * @method void setSessionName(string $SessionName) 设置修改后的会话名称（已去除首尾空白）；只改配置时回显会话当前名称
 * @method boolean getSessionConfigProcessed() 获取本次请求的 SessionConfig 是否已被服务端处理；请求带了配置且处理成功时为 true，未携带配置时缺省
 * @method void setSessionConfigProcessed(boolean $SessionConfigProcessed) 设置本次请求的 SessionConfig 是否已被服务端处理；请求带了配置且处理成功时为 true，未携带配置时缺省
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class ModifyAgentSessionResponse extends AbstractModel
{
    /**
     * @var string 会话 ID
     */
    public $SessionId;

    /**
     * @var string 修改后的会话名称（已去除首尾空白）；只改配置时回显会话当前名称
     */
    public $SessionName;

    /**
     * @var boolean 本次请求的 SessionConfig 是否已被服务端处理；请求带了配置且处理成功时为 true，未携带配置时缺省
     */
    public $SessionConfigProcessed;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $SessionId 会话 ID
     * @param string $SessionName 修改后的会话名称（已去除首尾空白）；只改配置时回显会话当前名称
     * @param boolean $SessionConfigProcessed 本次请求的 SessionConfig 是否已被服务端处理；请求带了配置且处理成功时为 true，未携带配置时缺省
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
        if (array_key_exists("SessionId",$param) and $param["SessionId"] !== null) {
            $this->SessionId = $param["SessionId"];
        }

        if (array_key_exists("SessionName",$param) and $param["SessionName"] !== null) {
            $this->SessionName = $param["SessionName"];
        }

        if (array_key_exists("SessionConfigProcessed",$param) and $param["SessionConfigProcessed"] !== null) {
            $this->SessionConfigProcessed = $param["SessionConfigProcessed"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
