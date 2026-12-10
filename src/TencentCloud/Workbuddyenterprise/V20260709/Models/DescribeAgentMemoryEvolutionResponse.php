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
 * DescribeAgentMemoryEvolution返回参数结构体
 *
 * @method string getEvolutionId() 获取<p>进化记录 ID</p>
 * @method void setEvolutionId(string $EvolutionId) 设置<p>进化记录 ID</p>
 * @method string getVersionName() 获取<p>版本名称</p>
 * @method void setVersionName(string $VersionName) 设置<p>版本名称</p>
 * @method string getStatus() 获取<p>整体状态，取值同 MemoryEvolution.Status</p>
 * @method void setStatus(string $Status) 设置<p>整体状态，取值同 MemoryEvolution.Status</p>
 * @method string getReviewStatus() 获取<p>审核状态，取值同 MemoryEvolution.ReviewStatus；不适用时不返回</p>
 * @method void setReviewStatus(string $ReviewStatus) 设置<p>审核状态，取值同 MemoryEvolution.ReviewStatus；不适用时不返回</p>
 * @method string getEffectStatus() 获取<p>生效状态，取值同 MemoryEvolution.EffectStatus；不适用时不返回</p>
 * @method void setEffectStatus(string $EffectStatus) 设置<p>生效状态，取值同 MemoryEvolution.EffectStatus；不适用时不返回</p>
 * @method string getCreatedTime() 获取<p>创建时间（RFC3339，UTC）</p>
 * @method void setCreatedTime(string $CreatedTime) 设置<p>创建时间（RFC3339，UTC）</p>
 * @method string getExpiredTime() 获取<p>到期时间（RFC3339，UTC），估算值：创建时间 + 72 小时</p>
 * @method void setExpiredTime(string $ExpiredTime) 设置<p>到期时间（RFC3339，UTC），估算值：创建时间 + 72 小时</p>
 * @method integer getUnconfirmedConflictGroupCount() 获取<p>还没选边的冲突组数（被单条驳回的变更不计）</p>
 * @method void setUnconfirmedConflictGroupCount(integer $UnconfirmedConflictGroupCount) 设置<p>还没选边的冲突组数（被单条驳回的变更不计）</p>
 * @method integer getRejectedChangeCount() 获取<p>被单条驳回的变更数</p>
 * @method void setRejectedChangeCount(integer $RejectedChangeCount) 设置<p>被单条驳回的变更数</p>
 * @method integer getTotalCount() 获取<p>变更总数</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>变更总数</p>
 * @method array getChangeSet() 获取<p>变更列表（分页后）；有冲突组的变更排在最前</p>
 * @method void setChangeSet(array $ChangeSet) 设置<p>变更列表（分页后）；有冲突组的变更排在最前</p>
 * @method boolean getChangesUnavailable() 获取<p>为 true 表示变更暂时读取失败（只会出现在已结束的记录上），不能当作“这一轮没有变更”</p>
 * @method void setChangesUnavailable(boolean $ChangesUnavailable) 设置<p>为 true 表示变更暂时读取失败（只会出现在已结束的记录上），不能当作“这一轮没有变更”</p>
 * @method array getReviewHistorySet() 获取<p>审批历史，最近的在前；空为 []</p>
 * @method void setReviewHistorySet(array $ReviewHistorySet) 设置<p>审批历史，最近的在前；空为 []</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeAgentMemoryEvolutionResponse extends AbstractModel
{
    /**
     * @var string <p>进化记录 ID</p>
     */
    public $EvolutionId;

    /**
     * @var string <p>版本名称</p>
     */
    public $VersionName;

    /**
     * @var string <p>整体状态，取值同 MemoryEvolution.Status</p>
     */
    public $Status;

    /**
     * @var string <p>审核状态，取值同 MemoryEvolution.ReviewStatus；不适用时不返回</p>
     */
    public $ReviewStatus;

    /**
     * @var string <p>生效状态，取值同 MemoryEvolution.EffectStatus；不适用时不返回</p>
     */
    public $EffectStatus;

    /**
     * @var string <p>创建时间（RFC3339，UTC）</p>
     */
    public $CreatedTime;

    /**
     * @var string <p>到期时间（RFC3339，UTC），估算值：创建时间 + 72 小时</p>
     */
    public $ExpiredTime;

    /**
     * @var integer <p>还没选边的冲突组数（被单条驳回的变更不计）</p>
     */
    public $UnconfirmedConflictGroupCount;

    /**
     * @var integer <p>被单条驳回的变更数</p>
     */
    public $RejectedChangeCount;

    /**
     * @var integer <p>变更总数</p>
     */
    public $TotalCount;

    /**
     * @var array <p>变更列表（分页后）；有冲突组的变更排在最前</p>
     */
    public $ChangeSet;

    /**
     * @var boolean <p>为 true 表示变更暂时读取失败（只会出现在已结束的记录上），不能当作“这一轮没有变更”</p>
     */
    public $ChangesUnavailable;

    /**
     * @var array <p>审批历史，最近的在前；空为 []</p>
     */
    public $ReviewHistorySet;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $EvolutionId <p>进化记录 ID</p>
     * @param string $VersionName <p>版本名称</p>
     * @param string $Status <p>整体状态，取值同 MemoryEvolution.Status</p>
     * @param string $ReviewStatus <p>审核状态，取值同 MemoryEvolution.ReviewStatus；不适用时不返回</p>
     * @param string $EffectStatus <p>生效状态，取值同 MemoryEvolution.EffectStatus；不适用时不返回</p>
     * @param string $CreatedTime <p>创建时间（RFC3339，UTC）</p>
     * @param string $ExpiredTime <p>到期时间（RFC3339，UTC），估算值：创建时间 + 72 小时</p>
     * @param integer $UnconfirmedConflictGroupCount <p>还没选边的冲突组数（被单条驳回的变更不计）</p>
     * @param integer $RejectedChangeCount <p>被单条驳回的变更数</p>
     * @param integer $TotalCount <p>变更总数</p>
     * @param array $ChangeSet <p>变更列表（分页后）；有冲突组的变更排在最前</p>
     * @param boolean $ChangesUnavailable <p>为 true 表示变更暂时读取失败（只会出现在已结束的记录上），不能当作“这一轮没有变更”</p>
     * @param array $ReviewHistorySet <p>审批历史，最近的在前；空为 []</p>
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
        if (array_key_exists("EvolutionId",$param) and $param["EvolutionId"] !== null) {
            $this->EvolutionId = $param["EvolutionId"];
        }

        if (array_key_exists("VersionName",$param) and $param["VersionName"] !== null) {
            $this->VersionName = $param["VersionName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ReviewStatus",$param) and $param["ReviewStatus"] !== null) {
            $this->ReviewStatus = $param["ReviewStatus"];
        }

        if (array_key_exists("EffectStatus",$param) and $param["EffectStatus"] !== null) {
            $this->EffectStatus = $param["EffectStatus"];
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("ExpiredTime",$param) and $param["ExpiredTime"] !== null) {
            $this->ExpiredTime = $param["ExpiredTime"];
        }

        if (array_key_exists("UnconfirmedConflictGroupCount",$param) and $param["UnconfirmedConflictGroupCount"] !== null) {
            $this->UnconfirmedConflictGroupCount = $param["UnconfirmedConflictGroupCount"];
        }

        if (array_key_exists("RejectedChangeCount",$param) and $param["RejectedChangeCount"] !== null) {
            $this->RejectedChangeCount = $param["RejectedChangeCount"];
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("ChangeSet",$param) and $param["ChangeSet"] !== null) {
            $this->ChangeSet = [];
            foreach ($param["ChangeSet"] as $key => $value){
                $obj = new MemoryEvolutionChange();
                $obj->deserialize($value);
                array_push($this->ChangeSet, $obj);
            }
        }

        if (array_key_exists("ChangesUnavailable",$param) and $param["ChangesUnavailable"] !== null) {
            $this->ChangesUnavailable = $param["ChangesUnavailable"];
        }

        if (array_key_exists("ReviewHistorySet",$param) and $param["ReviewHistorySet"] !== null) {
            $this->ReviewHistorySet = [];
            foreach ($param["ReviewHistorySet"] as $key => $value){
                $obj = new MemoryEvolutionReview();
                $obj->deserialize($value);
                array_push($this->ReviewHistorySet, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
