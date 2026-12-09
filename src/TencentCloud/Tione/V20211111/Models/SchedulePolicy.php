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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 任务调度策略
 *
 * @method string getPriorityClass() 获取<p>任务优先级，取值 p0~p9，p0 最高、p9 最低</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPriorityClass(string $PriorityClass) 设置<p>任务优先级，取值 p0~p9，p0 最高、p9 最低</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getBackOffLimit() 获取<p>异常重启次数</p><p>取值范围：[0, 100]</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBackOffLimit(integer $BackOffLimit) 设置<p>异常重启次数</p><p>取值范围：[0, 100]</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getCrossResourceGroupScheduling() 获取<p>是否支持跨资源组调度</p><p>默认值：false</p><p>开启后，任务调度策略中会带上跨资源组调度标记</p>
 * @method void setCrossResourceGroupScheduling(boolean $CrossResourceGroupScheduling) 设置<p>是否支持跨资源组调度</p><p>默认值：false</p><p>开启后，任务调度策略中会带上跨资源组调度标记</p>
 * @method boolean getDisableTaskFailureAsRestartTrigger() 获取<p>是否关闭任务失败作为重启触发条件</p><p>默认值：false</p><ul><li>取值含义：true 表示关闭任务失败触发，false 表示开启（默认，任务失败即重启）。</li><li>本字段单独为 true 不会关闭重启，仍为任务失败即重启。</li><li>只有与 CheckNodeFailureAsRestartTrigger 同时为 true，才改为节点故障触发（判定规则见该字段）。</li></ul>
 * @method void setDisableTaskFailureAsRestartTrigger(boolean $DisableTaskFailureAsRestartTrigger) 设置<p>是否关闭任务失败作为重启触发条件</p><p>默认值：false</p><ul><li>取值含义：true 表示关闭任务失败触发，false 表示开启（默认，任务失败即重启）。</li><li>本字段单独为 true 不会关闭重启，仍为任务失败即重启。</li><li>只有与 CheckNodeFailureAsRestartTrigger 同时为 true，才改为节点故障触发（判定规则见该字段）。</li></ul>
 * @method boolean getCheckNodeFailureAsRestartTrigger() 获取<p>是否开启节点故障作为重启触发条件</p><p>默认值：false</p><ul><li>取值含义：true 表示开启节点故障触发，false 表示关闭（默认）。</li><li>生效条件：需与 DisableTaskFailureAsRestartTrigger 同时为 true。</li><li>生效后行为：任务失败后先确认节点故障，确认后才重启，超时未确认则不重启。</li><li>未同时为 true 时（含本字段单独为 true）：任务失败即重启。</li></ul>
 * @method void setCheckNodeFailureAsRestartTrigger(boolean $CheckNodeFailureAsRestartTrigger) 设置<p>是否开启节点故障作为重启触发条件</p><p>默认值：false</p><ul><li>取值含义：true 表示开启节点故障触发，false 表示关闭（默认）。</li><li>生效条件：需与 DisableTaskFailureAsRestartTrigger 同时为 true。</li><li>生效后行为：任务失败后先确认节点故障，确认后才重启，超时未确认则不重启。</li><li>未同时为 true 时（含本字段单独为 true）：任务失败即重启。</li></ul>
 * @method ResourceReservationConfig getResourceReservationConfig() 获取<p>重启保留资源配置</p>
 * @method void setResourceReservationConfig(ResourceReservationConfig $ResourceReservationConfig) 设置<p>重启保留资源配置</p>
 */
class SchedulePolicy extends AbstractModel
{
    /**
     * @var string <p>任务优先级，取值 p0~p9，p0 最高、p9 最低</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PriorityClass;

    /**
     * @var integer <p>异常重启次数</p><p>取值范围：[0, 100]</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BackOffLimit;

    /**
     * @var boolean <p>是否支持跨资源组调度</p><p>默认值：false</p><p>开启后，任务调度策略中会带上跨资源组调度标记</p>
     */
    public $CrossResourceGroupScheduling;

    /**
     * @var boolean <p>是否关闭任务失败作为重启触发条件</p><p>默认值：false</p><ul><li>取值含义：true 表示关闭任务失败触发，false 表示开启（默认，任务失败即重启）。</li><li>本字段单独为 true 不会关闭重启，仍为任务失败即重启。</li><li>只有与 CheckNodeFailureAsRestartTrigger 同时为 true，才改为节点故障触发（判定规则见该字段）。</li></ul>
     */
    public $DisableTaskFailureAsRestartTrigger;

    /**
     * @var boolean <p>是否开启节点故障作为重启触发条件</p><p>默认值：false</p><ul><li>取值含义：true 表示开启节点故障触发，false 表示关闭（默认）。</li><li>生效条件：需与 DisableTaskFailureAsRestartTrigger 同时为 true。</li><li>生效后行为：任务失败后先确认节点故障，确认后才重启，超时未确认则不重启。</li><li>未同时为 true 时（含本字段单独为 true）：任务失败即重启。</li></ul>
     */
    public $CheckNodeFailureAsRestartTrigger;

    /**
     * @var ResourceReservationConfig <p>重启保留资源配置</p>
     */
    public $ResourceReservationConfig;

    /**
     * @param string $PriorityClass <p>任务优先级，取值 p0~p9，p0 最高、p9 最低</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $BackOffLimit <p>异常重启次数</p><p>取值范围：[0, 100]</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $CrossResourceGroupScheduling <p>是否支持跨资源组调度</p><p>默认值：false</p><p>开启后，任务调度策略中会带上跨资源组调度标记</p>
     * @param boolean $DisableTaskFailureAsRestartTrigger <p>是否关闭任务失败作为重启触发条件</p><p>默认值：false</p><ul><li>取值含义：true 表示关闭任务失败触发，false 表示开启（默认，任务失败即重启）。</li><li>本字段单独为 true 不会关闭重启，仍为任务失败即重启。</li><li>只有与 CheckNodeFailureAsRestartTrigger 同时为 true，才改为节点故障触发（判定规则见该字段）。</li></ul>
     * @param boolean $CheckNodeFailureAsRestartTrigger <p>是否开启节点故障作为重启触发条件</p><p>默认值：false</p><ul><li>取值含义：true 表示开启节点故障触发，false 表示关闭（默认）。</li><li>生效条件：需与 DisableTaskFailureAsRestartTrigger 同时为 true。</li><li>生效后行为：任务失败后先确认节点故障，确认后才重启，超时未确认则不重启。</li><li>未同时为 true 时（含本字段单独为 true）：任务失败即重启。</li></ul>
     * @param ResourceReservationConfig $ResourceReservationConfig <p>重启保留资源配置</p>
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
        if (array_key_exists("PriorityClass",$param) and $param["PriorityClass"] !== null) {
            $this->PriorityClass = $param["PriorityClass"];
        }

        if (array_key_exists("BackOffLimit",$param) and $param["BackOffLimit"] !== null) {
            $this->BackOffLimit = $param["BackOffLimit"];
        }

        if (array_key_exists("CrossResourceGroupScheduling",$param) and $param["CrossResourceGroupScheduling"] !== null) {
            $this->CrossResourceGroupScheduling = $param["CrossResourceGroupScheduling"];
        }

        if (array_key_exists("DisableTaskFailureAsRestartTrigger",$param) and $param["DisableTaskFailureAsRestartTrigger"] !== null) {
            $this->DisableTaskFailureAsRestartTrigger = $param["DisableTaskFailureAsRestartTrigger"];
        }

        if (array_key_exists("CheckNodeFailureAsRestartTrigger",$param) and $param["CheckNodeFailureAsRestartTrigger"] !== null) {
            $this->CheckNodeFailureAsRestartTrigger = $param["CheckNodeFailureAsRestartTrigger"];
        }

        if (array_key_exists("ResourceReservationConfig",$param) and $param["ResourceReservationConfig"] !== null) {
            $this->ResourceReservationConfig = new ResourceReservationConfig();
            $this->ResourceReservationConfig->deserialize($param["ResourceReservationConfig"]);
        }
    }
}
