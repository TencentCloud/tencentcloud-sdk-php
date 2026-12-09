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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCloudFunctionMetrics请求参数结构体
 *
 * @method string getZoneId() 获取<p>Makers 站点 ID</p>
 * @method void setZoneId(string $ZoneId) 设置<p>Makers 站点 ID</p>
 * @method string getStartTime() 获取<p>开始时间，带显式时区的严格 ISO 8601（Z 或 ±HH:mm）</p>
 * @method void setStartTime(string $StartTime) 设置<p>开始时间，带显式时区的严格 ISO 8601（Z 或 ±HH:mm）</p>
 * @method string getEndTime() 获取<p>结束时间，格式同 StartTime</p>
 * @method void setEndTime(string $EndTime) 设置<p>结束时间，格式同 StartTime</p>
 * @method string getInterval() 获取<p>聚合粒度：5min（跨度 ≤ 3 天）、hour（≤ 8 天）、day（≤ 32 天）</p>
 * @method void setInterval(string $Interval) 设置<p>聚合粒度：5min（跨度 ≤ 3 天）、hour（≤ 8 天）、day（≤ 32 天）</p>
 * @method array getMetrics() 获取<p>非空指标列表：request_count、duration、mem_usage、mem_duration、status_code、path_top、error_rate</p>
 * @method void setMetrics(array $Metrics) 设置<p>非空指标列表：request_count、duration、mem_usage、mem_duration、status_code、path_top、error_rate</p>
 * @method string getProjectId() 获取<p>项目 ID，按单项目过滤</p>
 * @method void setProjectId(string $ProjectId) 设置<p>项目 ID，按单项目过滤</p>
 * @method string getProjectType() 获取<p>项目类型：cloud_function、agent</p>
 * @method void setProjectType(string $ProjectType) 设置<p>项目类型：cloud_function、agent</p>
 * @method string getEnv() 获取<p>部署环境 slug（大小写敏感）：Production、Preview</p>
 * @method void setEnv(string $Env) 设置<p>部署环境 slug（大小写敏感）：Production、Preview</p>
 */
class DescribeCloudFunctionMetricsRequest extends AbstractModel
{
    /**
     * @var string <p>Makers 站点 ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>开始时间，带显式时区的严格 ISO 8601（Z 或 ±HH:mm）</p>
     */
    public $StartTime;

    /**
     * @var string <p>结束时间，格式同 StartTime</p>
     */
    public $EndTime;

    /**
     * @var string <p>聚合粒度：5min（跨度 ≤ 3 天）、hour（≤ 8 天）、day（≤ 32 天）</p>
     */
    public $Interval;

    /**
     * @var array <p>非空指标列表：request_count、duration、mem_usage、mem_duration、status_code、path_top、error_rate</p>
     */
    public $Metrics;

    /**
     * @var string <p>项目 ID，按单项目过滤</p>
     */
    public $ProjectId;

    /**
     * @var string <p>项目类型：cloud_function、agent</p>
     */
    public $ProjectType;

    /**
     * @var string <p>部署环境 slug（大小写敏感）：Production、Preview</p>
     */
    public $Env;

    /**
     * @param string $ZoneId <p>Makers 站点 ID</p>
     * @param string $StartTime <p>开始时间，带显式时区的严格 ISO 8601（Z 或 ±HH:mm）</p>
     * @param string $EndTime <p>结束时间，格式同 StartTime</p>
     * @param string $Interval <p>聚合粒度：5min（跨度 ≤ 3 天）、hour（≤ 8 天）、day（≤ 32 天）</p>
     * @param array $Metrics <p>非空指标列表：request_count、duration、mem_usage、mem_duration、status_code、path_top、error_rate</p>
     * @param string $ProjectId <p>项目 ID，按单项目过滤</p>
     * @param string $ProjectType <p>项目类型：cloud_function、agent</p>
     * @param string $Env <p>部署环境 slug（大小写敏感）：Production、Preview</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Interval",$param) and $param["Interval"] !== null) {
            $this->Interval = $param["Interval"];
        }

        if (array_key_exists("Metrics",$param) and $param["Metrics"] !== null) {
            $this->Metrics = $param["Metrics"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("ProjectType",$param) and $param["ProjectType"] !== null) {
            $this->ProjectType = $param["ProjectType"];
        }

        if (array_key_exists("Env",$param) and $param["Env"] !== null) {
            $this->Env = $param["Env"];
        }
    }
}
