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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AI 网关消费者组关联配额列表及完整关系范围的告警统计。
 *
 * @method integer getTotalCount() 获取<p>筛选后、分页前的规则总数。</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>筛选后、分页前的规则总数。</p>
 * @method array getDataList() 获取<p>分页配额明细，空结果为 []。</p>
 * @method void setDataList(array $DataList) 设置<p>分页配额明细，空结果为 []。</p>
 * @method AIGWQuotaAlarmStatistics getAlarmStatistics() 获取<p>关系范围及 QuotaType / PeriodUnit 筛选后的告警统计，不受 AlarmLevels 或分页影响。</p>
 * @method void setAlarmStatistics(AIGWQuotaAlarmStatistics $AlarmStatistics) 设置<p>关系范围及 QuotaType / PeriodUnit 筛选后的告警统计，不受 AlarmLevels 或分页影响。</p>
 * @method string getOrganizationRevision() 获取<p>当前组织目录版本的不透明摘要，仅用于诊断，不是保存参数或并发锁。</p>
 * @method void setOrganizationRevision(string $OrganizationRevision) 设置<p>当前组织目录版本的不透明摘要，仅用于诊断，不是保存参数或并发锁。</p>
 */
class AIGWConsumerGroupAIQuotaListResult extends AbstractModel
{
    /**
     * @var integer <p>筛选后、分页前的规则总数。</p>
     */
    public $TotalCount;

    /**
     * @var array <p>分页配额明细，空结果为 []。</p>
     */
    public $DataList;

    /**
     * @var AIGWQuotaAlarmStatistics <p>关系范围及 QuotaType / PeriodUnit 筛选后的告警统计，不受 AlarmLevels 或分页影响。</p>
     */
    public $AlarmStatistics;

    /**
     * @var string <p>当前组织目录版本的不透明摘要，仅用于诊断，不是保存参数或并发锁。</p>
     */
    public $OrganizationRevision;

    /**
     * @param integer $TotalCount <p>筛选后、分页前的规则总数。</p>
     * @param array $DataList <p>分页配额明细，空结果为 []。</p>
     * @param AIGWQuotaAlarmStatistics $AlarmStatistics <p>关系范围及 QuotaType / PeriodUnit 筛选后的告警统计，不受 AlarmLevels 或分页影响。</p>
     * @param string $OrganizationRevision <p>当前组织目录版本的不透明摘要，仅用于诊断，不是保存参数或并发锁。</p>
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
        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("DataList",$param) and $param["DataList"] !== null) {
            $this->DataList = [];
            foreach ($param["DataList"] as $key => $value){
                $obj = new AIGWQuotaRelationListItem();
                $obj->deserialize($value);
                array_push($this->DataList, $obj);
            }
        }

        if (array_key_exists("AlarmStatistics",$param) and $param["AlarmStatistics"] !== null) {
            $this->AlarmStatistics = new AIGWQuotaAlarmStatistics();
            $this->AlarmStatistics->deserialize($param["AlarmStatistics"]);
        }

        if (array_key_exists("OrganizationRevision",$param) and $param["OrganizationRevision"] !== null) {
            $this->OrganizationRevision = $param["OrganizationRevision"];
        }
    }
}
