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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateLogUsageDetailExport返回参数结构体
 *
 * @method string getExportId() 获取<p>导出任务 ID。</p>
 * @method void setExportId(string $ExportId) 设置<p>导出任务 ID。</p>
 * @method string getStatus() 获取<p>任务状态。取值：</p><ul><li>pending：排队中，等待后台推进</li><li>exporting：CLS 导出中</li><li>merging：CLS 已完成，正在回填结算状态并生成文件</li><li>completed：已完成，DownloadUrl 可用</li><li>failed：失败</li><li>expired：已过期</li></ul>
 * @method void setStatus(string $Status) 设置<p>任务状态。取值：</p><ul><li>pending：排队中，等待后台推进</li><li>exporting：CLS 导出中</li><li>merging：CLS 已完成，正在回填结算状态并生成文件</li><li>completed：已完成，DownloadUrl 可用</li><li>failed：失败</li><li>expired：已过期</li></ul>
 * @method string getEffectiveFrom() 获取<p>实际生效的起始时间，RFC3339 格式。若请求的 From 早于日志保留期，会被裁剪到此值，此时 Truncated 为 true。</p>
 * @method void setEffectiveFrom(string $EffectiveFrom) 设置<p>实际生效的起始时间，RFC3339 格式。若请求的 From 早于日志保留期，会被裁剪到此值，此时 Truncated 为 true。</p>
 * @method integer getRetentionDays() 获取<p>日志主题当前保留天数。由 CLS 主题配置动态读取，非固定值。</p>
 * @method void setRetentionDays(integer $RetentionDays) 设置<p>日志主题当前保留天数。由 CLS 主题配置动态读取，非固定值。</p>
 * @method boolean getTruncated() 获取<p>是否因超出日志保留期被裁剪。为 true 表示请求的起始时间早于保留期，仅导出了保留期内的数据。</p>
 * @method void setTruncated(boolean $Truncated) 设置<p>是否因超出日志保留期被裁剪。为 true 表示请求的起始时间早于保留期，仅导出了保留期内的数据。</p>
 * @method integer getEstimatedRows() 获取<p>预估导出条数。预检为强制步骤，创建前必定执行；本字段为预检得到的精确行数。</p>
 * @method void setEstimatedRows(integer $EstimatedRows) 设置<p>预估导出条数。预检为强制步骤，创建前必定执行；本字段为预检得到的精确行数。</p>
 * @method integer getShardCount() 获取<p>实际创建的分片数。CLS 单任务有 5000 万条上限，数据量较大时会自动分片。</p>
 * @method void setShardCount(integer $ShardCount) 设置<p>实际创建的分片数。CLS 单任务有 5000 万条上限，数据量较大时会自动分片。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class CreateLogUsageDetailExportResponse extends AbstractModel
{
    /**
     * @var string <p>导出任务 ID。</p>
     */
    public $ExportId;

    /**
     * @var string <p>任务状态。取值：</p><ul><li>pending：排队中，等待后台推进</li><li>exporting：CLS 导出中</li><li>merging：CLS 已完成，正在回填结算状态并生成文件</li><li>completed：已完成，DownloadUrl 可用</li><li>failed：失败</li><li>expired：已过期</li></ul>
     */
    public $Status;

    /**
     * @var string <p>实际生效的起始时间，RFC3339 格式。若请求的 From 早于日志保留期，会被裁剪到此值，此时 Truncated 为 true。</p>
     */
    public $EffectiveFrom;

    /**
     * @var integer <p>日志主题当前保留天数。由 CLS 主题配置动态读取，非固定值。</p>
     */
    public $RetentionDays;

    /**
     * @var boolean <p>是否因超出日志保留期被裁剪。为 true 表示请求的起始时间早于保留期，仅导出了保留期内的数据。</p>
     */
    public $Truncated;

    /**
     * @var integer <p>预估导出条数。预检为强制步骤，创建前必定执行；本字段为预检得到的精确行数。</p>
     */
    public $EstimatedRows;

    /**
     * @var integer <p>实际创建的分片数。CLS 单任务有 5000 万条上限，数据量较大时会自动分片。</p>
     */
    public $ShardCount;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $ExportId <p>导出任务 ID。</p>
     * @param string $Status <p>任务状态。取值：</p><ul><li>pending：排队中，等待后台推进</li><li>exporting：CLS 导出中</li><li>merging：CLS 已完成，正在回填结算状态并生成文件</li><li>completed：已完成，DownloadUrl 可用</li><li>failed：失败</li><li>expired：已过期</li></ul>
     * @param string $EffectiveFrom <p>实际生效的起始时间，RFC3339 格式。若请求的 From 早于日志保留期，会被裁剪到此值，此时 Truncated 为 true。</p>
     * @param integer $RetentionDays <p>日志主题当前保留天数。由 CLS 主题配置动态读取，非固定值。</p>
     * @param boolean $Truncated <p>是否因超出日志保留期被裁剪。为 true 表示请求的起始时间早于保留期，仅导出了保留期内的数据。</p>
     * @param integer $EstimatedRows <p>预估导出条数。预检为强制步骤，创建前必定执行；本字段为预检得到的精确行数。</p>
     * @param integer $ShardCount <p>实际创建的分片数。CLS 单任务有 5000 万条上限，数据量较大时会自动分片。</p>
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
        if (array_key_exists("ExportId",$param) and $param["ExportId"] !== null) {
            $this->ExportId = $param["ExportId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("EffectiveFrom",$param) and $param["EffectiveFrom"] !== null) {
            $this->EffectiveFrom = $param["EffectiveFrom"];
        }

        if (array_key_exists("RetentionDays",$param) and $param["RetentionDays"] !== null) {
            $this->RetentionDays = $param["RetentionDays"];
        }

        if (array_key_exists("Truncated",$param) and $param["Truncated"] !== null) {
            $this->Truncated = $param["Truncated"];
        }

        if (array_key_exists("EstimatedRows",$param) and $param["EstimatedRows"] !== null) {
            $this->EstimatedRows = $param["EstimatedRows"];
        }

        if (array_key_exists("ShardCount",$param) and $param["ShardCount"] !== null) {
            $this->ShardCount = $param["ShardCount"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
