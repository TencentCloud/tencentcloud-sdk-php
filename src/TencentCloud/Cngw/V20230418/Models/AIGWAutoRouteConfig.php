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
 * AI 网关 AUTO 智能路由配置
 *
 * @method string getDefaultModelServiceId() 获取<p>默认模型服务 ID，属于该实例。意图未命中、低于置信度阈值或识别失败时转发到这里。</p>
 * @method void setDefaultModelServiceId(string $DefaultModelServiceId) 设置<p>默认模型服务 ID，属于该实例。意图未命中、低于置信度阈值或识别失败时转发到这里。</p>
 * @method string getIntentModelServiceId() 获取<p>运行时意图识别使用的模型服务 ID，须属于当前网关。</p>
 * @method void setIntentModelServiceId(string $IntentModelServiceId) 设置<p>运行时意图识别使用的模型服务 ID，须属于当前网关。</p>
 * @method array getRules() 获取<p>至少 2 条，意图不能重复，目标至少覆盖 2 个不同的模型服务。规则条数上限按网关实例的 AutoRouteRuleCount 配额校验。</p>
 * @method void setRules(array $Rules) 设置<p>至少 2 条，意图不能重复，目标至少覆盖 2 个不同的模型服务。规则条数上限按网关实例的 AutoRouteRuleCount 配额校验。</p>
 * @method float getConfidenceThreshold() 获取<p>创建和修改必填，0～1。</p>
 * @method void setConfidenceThreshold(float $ConfidenceThreshold) 设置<p>创建和修改必填，0～1。</p>
 * @method string getDefaultModelServiceName() 获取<p>默认模型服务名称。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDefaultModelServiceName(string $DefaultModelServiceName) 设置<p>默认模型服务名称。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getIntentModelServiceName() 获取<p>意图识别模型服务名称。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIntentModelServiceName(string $IntentModelServiceName) 设置<p>意图识别模型服务名称。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getCompressionEnabled() 获取<p>是否开启智能压缩，缺省 false。开启后平台按内置配置压缩工具结果内容，按内容形态自动选择压缩器，CCR 可找回原文；要求实例具备上下文压缩资格，不满足时返回 OperationDenied.OperationDenied。修改模型 API 时按完整替换，不传等同关闭；路由策略改为非 AUTO 时自动关闭。查询返回当前开关，生效进度见 CompressionStatus。</p>
 * @method void setCompressionEnabled(boolean $CompressionEnabled) 设置<p>是否开启智能压缩，缺省 false。开启后平台按内置配置压缩工具结果内容，按内容形态自动选择压缩器，CCR 可找回原文；要求实例具备上下文压缩资格，不满足时返回 OperationDenied.OperationDenied。修改模型 API 时按完整替换，不传等同关闭；路由策略改为非 AUTO 时自动关闭。查询返回当前开关，生效进度见 CompressionStatus。</p>
 * @method string getCompressionStatus() 获取<p>智能压缩状态，只读，仅查询返回，提交时忽略。取值：Disabled 未开启；Enabling 开启中（资源准备与配置下发进行中）；Enabled 已生效；Disabling 关闭中；Failed 失败（原因见 CompressionError）。</p>
 * @method void setCompressionStatus(string $CompressionStatus) 设置<p>智能压缩状态，只读，仅查询返回，提交时忽略。取值：Disabled 未开启；Enabling 开启中（资源准备与配置下发进行中）；Enabled 已生效；Disabling 关闭中；Failed 失败（原因见 CompressionError）。</p>
 * @method string getCompressionError() 获取<p>智能压缩失败原因，只读，仅查询返回，提交时忽略。CompressionStatus 为 Failed 时为脱敏后的失败原因，最长 256 字符；其他状态为空字符串。</p>
 * @method void setCompressionError(string $CompressionError) 设置<p>智能压缩失败原因，只读，仅查询返回，提交时忽略。CompressionStatus 为 Failed 时为脱敏后的失败原因，最长 256 字符；其他状态为空字符串。</p>
 */
class AIGWAutoRouteConfig extends AbstractModel
{
    /**
     * @var string <p>默认模型服务 ID，属于该实例。意图未命中、低于置信度阈值或识别失败时转发到这里。</p>
     */
    public $DefaultModelServiceId;

    /**
     * @var string <p>运行时意图识别使用的模型服务 ID，须属于当前网关。</p>
     */
    public $IntentModelServiceId;

    /**
     * @var array <p>至少 2 条，意图不能重复，目标至少覆盖 2 个不同的模型服务。规则条数上限按网关实例的 AutoRouteRuleCount 配额校验。</p>
     */
    public $Rules;

    /**
     * @var float <p>创建和修改必填，0～1。</p>
     */
    public $ConfidenceThreshold;

    /**
     * @var string <p>默认模型服务名称。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DefaultModelServiceName;

    /**
     * @var string <p>意图识别模型服务名称。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IntentModelServiceName;

    /**
     * @var boolean <p>是否开启智能压缩，缺省 false。开启后平台按内置配置压缩工具结果内容，按内容形态自动选择压缩器，CCR 可找回原文；要求实例具备上下文压缩资格，不满足时返回 OperationDenied.OperationDenied。修改模型 API 时按完整替换，不传等同关闭；路由策略改为非 AUTO 时自动关闭。查询返回当前开关，生效进度见 CompressionStatus。</p>
     */
    public $CompressionEnabled;

    /**
     * @var string <p>智能压缩状态，只读，仅查询返回，提交时忽略。取值：Disabled 未开启；Enabling 开启中（资源准备与配置下发进行中）；Enabled 已生效；Disabling 关闭中；Failed 失败（原因见 CompressionError）。</p>
     */
    public $CompressionStatus;

    /**
     * @var string <p>智能压缩失败原因，只读，仅查询返回，提交时忽略。CompressionStatus 为 Failed 时为脱敏后的失败原因，最长 256 字符；其他状态为空字符串。</p>
     */
    public $CompressionError;

    /**
     * @param string $DefaultModelServiceId <p>默认模型服务 ID，属于该实例。意图未命中、低于置信度阈值或识别失败时转发到这里。</p>
     * @param string $IntentModelServiceId <p>运行时意图识别使用的模型服务 ID，须属于当前网关。</p>
     * @param array $Rules <p>至少 2 条，意图不能重复，目标至少覆盖 2 个不同的模型服务。规则条数上限按网关实例的 AutoRouteRuleCount 配额校验。</p>
     * @param float $ConfidenceThreshold <p>创建和修改必填，0～1。</p>
     * @param string $DefaultModelServiceName <p>默认模型服务名称。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $IntentModelServiceName <p>意图识别模型服务名称。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $CompressionEnabled <p>是否开启智能压缩，缺省 false。开启后平台按内置配置压缩工具结果内容，按内容形态自动选择压缩器，CCR 可找回原文；要求实例具备上下文压缩资格，不满足时返回 OperationDenied.OperationDenied。修改模型 API 时按完整替换，不传等同关闭；路由策略改为非 AUTO 时自动关闭。查询返回当前开关，生效进度见 CompressionStatus。</p>
     * @param string $CompressionStatus <p>智能压缩状态，只读，仅查询返回，提交时忽略。取值：Disabled 未开启；Enabling 开启中（资源准备与配置下发进行中）；Enabled 已生效；Disabling 关闭中；Failed 失败（原因见 CompressionError）。</p>
     * @param string $CompressionError <p>智能压缩失败原因，只读，仅查询返回，提交时忽略。CompressionStatus 为 Failed 时为脱敏后的失败原因，最长 256 字符；其他状态为空字符串。</p>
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
        if (array_key_exists("DefaultModelServiceId",$param) and $param["DefaultModelServiceId"] !== null) {
            $this->DefaultModelServiceId = $param["DefaultModelServiceId"];
        }

        if (array_key_exists("IntentModelServiceId",$param) and $param["IntentModelServiceId"] !== null) {
            $this->IntentModelServiceId = $param["IntentModelServiceId"];
        }

        if (array_key_exists("Rules",$param) and $param["Rules"] !== null) {
            $this->Rules = [];
            foreach ($param["Rules"] as $key => $value){
                $obj = new AIGWAutoRouteRule();
                $obj->deserialize($value);
                array_push($this->Rules, $obj);
            }
        }

        if (array_key_exists("ConfidenceThreshold",$param) and $param["ConfidenceThreshold"] !== null) {
            $this->ConfidenceThreshold = $param["ConfidenceThreshold"];
        }

        if (array_key_exists("DefaultModelServiceName",$param) and $param["DefaultModelServiceName"] !== null) {
            $this->DefaultModelServiceName = $param["DefaultModelServiceName"];
        }

        if (array_key_exists("IntentModelServiceName",$param) and $param["IntentModelServiceName"] !== null) {
            $this->IntentModelServiceName = $param["IntentModelServiceName"];
        }

        if (array_key_exists("CompressionEnabled",$param) and $param["CompressionEnabled"] !== null) {
            $this->CompressionEnabled = $param["CompressionEnabled"];
        }

        if (array_key_exists("CompressionStatus",$param) and $param["CompressionStatus"] !== null) {
            $this->CompressionStatus = $param["CompressionStatus"];
        }

        if (array_key_exists("CompressionError",$param) and $param["CompressionError"] !== null) {
            $this->CompressionError = $param["CompressionError"];
        }
    }
}
