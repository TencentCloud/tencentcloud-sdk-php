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
 * DescribeAgentMetricsByZone返回参数结构体
 *
 * @method array getOverview() 获取<p>概览 KPI 指标列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOverview(array $Overview) 设置<p>概览 KPI 指标列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getCharts() 获取<p>时序图表列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCharts(array $Charts) 设置<p>时序图表列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTotal() 获取<p>站点下全量 Agent 项目数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTotal(integer $Total) 设置<p>站点下全量 Agent 项目数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getProjects() 获取<p>当前页按项目拆分的明细列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProjects(array $Projects) 设置<p>当前页按项目拆分的明细列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getHitLimit() 获取<p>是否触达 APM 单次返回上限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHitLimit(boolean $HitLimit) 设置<p>是否触达 APM 单次返回上限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeAgentMetricsByZoneResponse extends AbstractModel
{
    /**
     * @var array <p>概览 KPI 指标列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Overview;

    /**
     * @var array <p>时序图表列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Charts;

    /**
     * @var integer <p>站点下全量 Agent 项目数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Total;

    /**
     * @var array <p>当前页按项目拆分的明细列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Projects;

    /**
     * @var boolean <p>是否触达 APM 单次返回上限</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $HitLimit;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $Overview <p>概览 KPI 指标列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Charts <p>时序图表列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Total <p>站点下全量 Agent 项目数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Projects <p>当前页按项目拆分的明细列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $HitLimit <p>是否触达 APM 单次返回上限</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Overview",$param) and $param["Overview"] !== null) {
            $this->Overview = [];
            foreach ($param["Overview"] as $key => $value){
                $obj = new AgentOverviewItem();
                $obj->deserialize($value);
                array_push($this->Overview, $obj);
            }
        }

        if (array_key_exists("Charts",$param) and $param["Charts"] !== null) {
            $this->Charts = [];
            foreach ($param["Charts"] as $key => $value){
                $obj = new AgentMetricChart();
                $obj->deserialize($value);
                array_push($this->Charts, $obj);
            }
        }

        if (array_key_exists("Total",$param) and $param["Total"] !== null) {
            $this->Total = $param["Total"];
        }

        if (array_key_exists("Projects",$param) and $param["Projects"] !== null) {
            $this->Projects = [];
            foreach ($param["Projects"] as $key => $value){
                $obj = new AgentZoneProjectMetric();
                $obj->deserialize($value);
                array_push($this->Projects, $obj);
            }
        }

        if (array_key_exists("HitLimit",$param) and $param["HitLimit"] !== null) {
            $this->HitLimit = $param["HitLimit"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
