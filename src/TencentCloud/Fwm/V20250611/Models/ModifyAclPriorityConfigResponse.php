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
namespace TencentCloud\Fwm\V20250611\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyAclPriorityConfig返回参数结构体
 *
 * @method string getMode() 获取修改后实际生效的优先级生成方式
 * @method void setMode(string $Mode) 设置修改后实际生效的优先级生成方式
 * @method string getRenumberError() 获取重刷相关错误信息。为空串表示无错误；非空时可能为「任务已创建但入队失败，将自动重试」或具体错误原因。仅用于排查与提示，不影响配置本身是否生效
 * @method void setRenumberError(string $RenumberError) 设置重刷相关错误信息。为空串表示无错误；非空时可能为「任务已创建但入队失败，将自动重试」或具体错误原因。仅用于排查与提示，不影响配置本身是否生效
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class ModifyAclPriorityConfigResponse extends AbstractModel
{
    /**
     * @var string 修改后实际生效的优先级生成方式
     */
    public $Mode;

    /**
     * @var string 重刷相关错误信息。为空串表示无错误；非空时可能为「任务已创建但入队失败，将自动重试」或具体错误原因。仅用于排查与提示，不影响配置本身是否生效
     */
    public $RenumberError;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $Mode 修改后实际生效的优先级生成方式
     * @param string $RenumberError 重刷相关错误信息。为空串表示无错误；非空时可能为「任务已创建但入队失败，将自动重试」或具体错误原因。仅用于排查与提示，不影响配置本身是否生效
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
        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("RenumberError",$param) and $param["RenumberError"] !== null) {
            $this->RenumberError = $param["RenumberError"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
