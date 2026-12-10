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
 * ModifyAgentMemoryEvolutionChange返回参数结构体
 *
 * @method MemoryEvolutionChange getChange() 获取修正后的该条变更
 * @method void setChange(MemoryEvolutionChange $Change) 设置修正后的该条变更
 * @method integer getUnconfirmedConflictGroupCount() 获取修正后这一轮仍未确认的冲突组数
 * @method void setUnconfirmedConflictGroupCount(integer $UnconfirmedConflictGroupCount) 设置修正后这一轮仍未确认的冲突组数
 * @method integer getRejectedChangeCount() 获取修正后这一轮被单条驳回的变更数
 * @method void setRejectedChangeCount(integer $RejectedChangeCount) 设置修正后这一轮被单条驳回的变更数
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class ModifyAgentMemoryEvolutionChangeResponse extends AbstractModel
{
    /**
     * @var MemoryEvolutionChange 修正后的该条变更
     */
    public $Change;

    /**
     * @var integer 修正后这一轮仍未确认的冲突组数
     */
    public $UnconfirmedConflictGroupCount;

    /**
     * @var integer 修正后这一轮被单条驳回的变更数
     */
    public $RejectedChangeCount;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param MemoryEvolutionChange $Change 修正后的该条变更
     * @param integer $UnconfirmedConflictGroupCount 修正后这一轮仍未确认的冲突组数
     * @param integer $RejectedChangeCount 修正后这一轮被单条驳回的变更数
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
        if (array_key_exists("Change",$param) and $param["Change"] !== null) {
            $this->Change = new MemoryEvolutionChange();
            $this->Change->deserialize($param["Change"]);
        }

        if (array_key_exists("UnconfirmedConflictGroupCount",$param) and $param["UnconfirmedConflictGroupCount"] !== null) {
            $this->UnconfirmedConflictGroupCount = $param["UnconfirmedConflictGroupCount"];
        }

        if (array_key_exists("RejectedChangeCount",$param) and $param["RejectedChangeCount"] !== null) {
            $this->RejectedChangeCount = $param["RejectedChangeCount"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
