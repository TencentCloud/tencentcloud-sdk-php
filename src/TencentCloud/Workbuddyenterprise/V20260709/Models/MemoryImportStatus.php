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
 * 一次导入的状态
 *
 * @method string getImportId() 获取<p>导入 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setImportId(string $ImportId) 设置<p>导入 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStatus() 获取<p>导入状态：RUNNING（处理中）/ SUCCEEDED（全部成功）/ PARTIAL_FAILED（部分段失败或未提交）/ FAILED（全部失败）/ NEEDS_REVIEW（待核对）。进入终态时概览已刷新（刷新重试用尽的情况除外）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatus(string $Status) 设置<p>导入状态：RUNNING（处理中）/ SUCCEEDED（全部成功）/ PARTIAL_FAILED（部分段失败或未提交）/ FAILED（全部失败）/ NEEDS_REVIEW（待核对）。进入终态时概览已刷新（刷新重试用尽的情况除外）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getSegmentCount() 获取<p>切分后的总段数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSegmentCount(integer $SegmentCount) 设置<p>切分后的总段数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getSubmittedCount() 获取<p>已提交给平台的段数；小于 SegmentCount 说明提交中途失败</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSubmittedCount(integer $SubmittedCount) 设置<p>已提交给平台的段数；小于 SegmentCount 说明提交中途失败</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getSucceededCount() 获取<p>平台处理成功的段数。不等于写入的条目数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSucceededCount(integer $SucceededCount) 设置<p>平台处理成功的段数。不等于写入的条目数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getFailedCount() 获取<p>平台处理失败的段数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFailedCount(integer $FailedCount) 设置<p>平台处理失败的段数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method MemberRef getOperator() 获取<p>操作人</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOperator(MemberRef $Operator) 设置<p>操作人</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreatedTime() 获取<p>创建时间（RFC3339，UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreatedTime(string $CreatedTime) 设置<p>创建时间（RFC3339，UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFinishedTime() 获取<p>结束时间（RFC3339，UTC），未结束不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFinishedTime(string $FinishedTime) 设置<p>结束时间（RFC3339，UTC），未结束不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class MemoryImportStatus extends AbstractModel
{
    /**
     * @var string <p>导入 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ImportId;

    /**
     * @var string <p>导入状态：RUNNING（处理中）/ SUCCEEDED（全部成功）/ PARTIAL_FAILED（部分段失败或未提交）/ FAILED（全部失败）/ NEEDS_REVIEW（待核对）。进入终态时概览已刷新（刷新重试用尽的情况除外）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Status;

    /**
     * @var integer <p>切分后的总段数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SegmentCount;

    /**
     * @var integer <p>已提交给平台的段数；小于 SegmentCount 说明提交中途失败</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SubmittedCount;

    /**
     * @var integer <p>平台处理成功的段数。不等于写入的条目数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SucceededCount;

    /**
     * @var integer <p>平台处理失败的段数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FailedCount;

    /**
     * @var MemberRef <p>操作人</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Operator;

    /**
     * @var string <p>创建时间（RFC3339，UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreatedTime;

    /**
     * @var string <p>结束时间（RFC3339，UTC），未结束不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FinishedTime;

    /**
     * @param string $ImportId <p>导入 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Status <p>导入状态：RUNNING（处理中）/ SUCCEEDED（全部成功）/ PARTIAL_FAILED（部分段失败或未提交）/ FAILED（全部失败）/ NEEDS_REVIEW（待核对）。进入终态时概览已刷新（刷新重试用尽的情况除外）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $SegmentCount <p>切分后的总段数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $SubmittedCount <p>已提交给平台的段数；小于 SegmentCount 说明提交中途失败</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $SucceededCount <p>平台处理成功的段数。不等于写入的条目数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $FailedCount <p>平台处理失败的段数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param MemberRef $Operator <p>操作人</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreatedTime <p>创建时间（RFC3339，UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FinishedTime <p>结束时间（RFC3339，UTC），未结束不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("ImportId",$param) and $param["ImportId"] !== null) {
            $this->ImportId = $param["ImportId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("SegmentCount",$param) and $param["SegmentCount"] !== null) {
            $this->SegmentCount = $param["SegmentCount"];
        }

        if (array_key_exists("SubmittedCount",$param) and $param["SubmittedCount"] !== null) {
            $this->SubmittedCount = $param["SubmittedCount"];
        }

        if (array_key_exists("SucceededCount",$param) and $param["SucceededCount"] !== null) {
            $this->SucceededCount = $param["SucceededCount"];
        }

        if (array_key_exists("FailedCount",$param) and $param["FailedCount"] !== null) {
            $this->FailedCount = $param["FailedCount"];
        }

        if (array_key_exists("Operator",$param) and $param["Operator"] !== null) {
            $this->Operator = new MemberRef();
            $this->Operator->deserialize($param["Operator"]);
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("FinishedTime",$param) and $param["FinishedTime"] !== null) {
            $this->FinishedTime = $param["FinishedTime"];
        }
    }
}
