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
 * 云函数与 Agent 时序指标响应体
 *
 * @method string getInterval() 获取<p>聚合粒度：5min、hour、day</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInterval(string $Interval) 设置<p>聚合粒度：5min、hour、day</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSite() 获取<p>站点大区：mainland、intl</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSite(string $Site) 设置<p>站点大区：mainland、intl</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getProjectType() 获取<p>项目类型回显：cloud_function 或 agent，未传为 null</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProjectType(string $ProjectType) 设置<p>项目类型回显：cloud_function 或 agent，未传为 null</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method CloudFunctionMetricsScope getScope() 获取<p>查询作用域</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setScope(CloudFunctionMetricsScope $Scope) 设置<p>查询作用域</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getStartTime() 获取<p>对齐后的查询起始 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStartTime(integer $StartTime) 设置<p>对齐后的查询起始 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getEndTime() 获取<p>对齐后的查询结束 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEndTime(integer $EndTime) 设置<p>对齐后的查询结束 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method CloudFunctionMetricsSeries getSeries() 获取<p>各指标时序数据</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSeries(CloudFunctionMetricsSeries $Series) 设置<p>各指标时序数据</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CloudFunctionMetricsData extends AbstractModel
{
    /**
     * @var string <p>聚合粒度：5min、hour、day</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Interval;

    /**
     * @var string <p>站点大区：mainland、intl</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Site;

    /**
     * @var string <p>项目类型回显：cloud_function 或 agent，未传为 null</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProjectType;

    /**
     * @var CloudFunctionMetricsScope <p>查询作用域</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Scope;

    /**
     * @var integer <p>对齐后的查询起始 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StartTime;

    /**
     * @var integer <p>对齐后的查询结束 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EndTime;

    /**
     * @var CloudFunctionMetricsSeries <p>各指标时序数据</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Series;

    /**
     * @param string $Interval <p>聚合粒度：5min、hour、day</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Site <p>站点大区：mainland、intl</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ProjectType <p>项目类型回显：cloud_function 或 agent，未传为 null</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param CloudFunctionMetricsScope $Scope <p>查询作用域</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $StartTime <p>对齐后的查询起始 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $EndTime <p>对齐后的查询结束 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param CloudFunctionMetricsSeries $Series <p>各指标时序数据</p>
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
        if (array_key_exists("Interval",$param) and $param["Interval"] !== null) {
            $this->Interval = $param["Interval"];
        }

        if (array_key_exists("Site",$param) and $param["Site"] !== null) {
            $this->Site = $param["Site"];
        }

        if (array_key_exists("ProjectType",$param) and $param["ProjectType"] !== null) {
            $this->ProjectType = $param["ProjectType"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = new CloudFunctionMetricsScope();
            $this->Scope->deserialize($param["Scope"]);
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Series",$param) and $param["Series"] !== null) {
            $this->Series = new CloudFunctionMetricsSeries();
            $this->Series->deserialize($param["Series"]);
        }
    }
}
