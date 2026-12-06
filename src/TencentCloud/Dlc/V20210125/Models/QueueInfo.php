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
namespace TencentCloud\Dlc\V20210125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 队列信息
 *
 * @method integer getId() 获取<p>队列ID</p>
 * @method void setId(integer $Id) 设置<p>队列ID</p>
 * @method string getQueueName() 获取<p>不可变的Code</p>
 * @method void setQueueName(string $QueueName) 设置<p>不可变的Code</p>
 * @method string getAlias() 获取<p>队列别名（用户可改显示名）；alias 为空时回落为 QueueName</p>
 * @method void setAlias(string $Alias) 设置<p>队列别名（用户可改显示名）；alias 为空时回落为 QueueName</p>
 * @method array getResourceUsage() 获取<p>资源用量列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceUsage(array $ResourceUsage) 设置<p>资源用量列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getResourceQuotas() 获取<p>队列各资源类型的实时余量（总量 / 已用量 / 可用量）。由 Kueue Prometheus 指标实时计算；监控关闭或查询失败时为 null，字段省略不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceQuotas(array $ResourceQuotas) 设置<p>队列各资源类型的实时余量（总量 / 已用量 / 可用量）。由 Kueue Prometheus 指标实时计算；监控关闭或查询失败时为 null，字段省略不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDescription() 获取<p>队列描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDescription(string $Description) 设置<p>队列描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getIsDefault() 获取<p>是否为默认队列</p>
 * @method void setIsDefault(integer $IsDefault) 设置<p>是否为默认队列</p>
 * @method integer getQueueType() 获取<p>队列类型：1-独占型，2-共享型</p>
 * @method void setQueueType(integer $QueueType) 设置<p>队列类型：1-独占型，2-共享型</p>
 * @method string getHybridElasticStatus() 获取<p>队列混合计费弹性状态（由队列开关与分区按量身份状态派生）</p><p>枚举值：</p><ul><li>NONE：未开通</li><li>PENDING：已提交开通，等待分区按量身份创建完成</li><li>ENABLED：已开通，分区按量身份运行中</li><li>FROZEN：已开通，但分区按量身份非运行中（欠费冻结等），弹性量已清零，恢复前不可扩容</li></ul>
 * @method void setHybridElasticStatus(string $HybridElasticStatus) 设置<p>队列混合计费弹性状态（由队列开关与分区按量身份状态派生）</p><p>枚举值：</p><ul><li>NONE：未开通</li><li>PENDING：已提交开通，等待分区按量身份创建完成</li><li>ENABLED：已开通，分区按量身份运行中</li><li>FROZEN：已开通，但分区按量身份非运行中（欠费冻结等），弹性量已清零，恢复前不可扩容</li></ul>
 * @method integer getMaxElasticCu() 获取<p>队列级混合弹性上限（CU），开通（HybridElasticEnabled=true）/修改（MaxElasticCu）时指定</p><p>仅 PENDING / ENABLED / FROZEN 状态的队列返回；未开通（NONE）或已关闭（自然回落中）时省略</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMaxElasticCu(integer $MaxElasticCu) 设置<p>队列级混合弹性上限（CU），开通（HybridElasticEnabled=true）/修改（MaxElasticCu）时指定</p><p>仅 PENDING / ENABLED / FROZEN 状态的队列返回；未开通（NONE）或已关闭（自然回落中）时省略</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class QueueInfo extends AbstractModel
{
    /**
     * @var integer <p>队列ID</p>
     */
    public $Id;

    /**
     * @var string <p>不可变的Code</p>
     */
    public $QueueName;

    /**
     * @var string <p>队列别名（用户可改显示名）；alias 为空时回落为 QueueName</p>
     */
    public $Alias;

    /**
     * @var array <p>资源用量列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceUsage;

    /**
     * @var array <p>队列各资源类型的实时余量（总量 / 已用量 / 可用量）。由 Kueue Prometheus 指标实时计算；监控关闭或查询失败时为 null，字段省略不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceQuotas;

    /**
     * @var string <p>队列描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Description;

    /**
     * @var integer <p>是否为默认队列</p>
     */
    public $IsDefault;

    /**
     * @var integer <p>队列类型：1-独占型，2-共享型</p>
     */
    public $QueueType;

    /**
     * @var string <p>队列混合计费弹性状态（由队列开关与分区按量身份状态派生）</p><p>枚举值：</p><ul><li>NONE：未开通</li><li>PENDING：已提交开通，等待分区按量身份创建完成</li><li>ENABLED：已开通，分区按量身份运行中</li><li>FROZEN：已开通，但分区按量身份非运行中（欠费冻结等），弹性量已清零，恢复前不可扩容</li></ul>
     */
    public $HybridElasticStatus;

    /**
     * @var integer <p>队列级混合弹性上限（CU），开通（HybridElasticEnabled=true）/修改（MaxElasticCu）时指定</p><p>仅 PENDING / ENABLED / FROZEN 状态的队列返回；未开通（NONE）或已关闭（自然回落中）时省略</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MaxElasticCu;

    /**
     * @param integer $Id <p>队列ID</p>
     * @param string $QueueName <p>不可变的Code</p>
     * @param string $Alias <p>队列别名（用户可改显示名）；alias 为空时回落为 QueueName</p>
     * @param array $ResourceUsage <p>资源用量列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ResourceQuotas <p>队列各资源类型的实时余量（总量 / 已用量 / 可用量）。由 Kueue Prometheus 指标实时计算；监控关闭或查询失败时为 null，字段省略不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Description <p>队列描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $IsDefault <p>是否为默认队列</p>
     * @param integer $QueueType <p>队列类型：1-独占型，2-共享型</p>
     * @param string $HybridElasticStatus <p>队列混合计费弹性状态（由队列开关与分区按量身份状态派生）</p><p>枚举值：</p><ul><li>NONE：未开通</li><li>PENDING：已提交开通，等待分区按量身份创建完成</li><li>ENABLED：已开通，分区按量身份运行中</li><li>FROZEN：已开通，但分区按量身份非运行中（欠费冻结等），弹性量已清零，恢复前不可扩容</li></ul>
     * @param integer $MaxElasticCu <p>队列级混合弹性上限（CU），开通（HybridElasticEnabled=true）/修改（MaxElasticCu）时指定</p><p>仅 PENDING / ENABLED / FROZEN 状态的队列返回；未开通（NONE）或已关闭（自然回落中）时省略</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("QueueName",$param) and $param["QueueName"] !== null) {
            $this->QueueName = $param["QueueName"];
        }

        if (array_key_exists("Alias",$param) and $param["Alias"] !== null) {
            $this->Alias = $param["Alias"];
        }

        if (array_key_exists("ResourceUsage",$param) and $param["ResourceUsage"] !== null) {
            $this->ResourceUsage = [];
            foreach ($param["ResourceUsage"] as $key => $value){
                $obj = new ResourceUsage();
                $obj->deserialize($value);
                array_push($this->ResourceUsage, $obj);
            }
        }

        if (array_key_exists("ResourceQuotas",$param) and $param["ResourceQuotas"] !== null) {
            $this->ResourceQuotas = [];
            foreach ($param["ResourceQuotas"] as $key => $value){
                $obj = new QueueResourceQuota();
                $obj->deserialize($value);
                array_push($this->ResourceQuotas, $obj);
            }
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("IsDefault",$param) and $param["IsDefault"] !== null) {
            $this->IsDefault = $param["IsDefault"];
        }

        if (array_key_exists("QueueType",$param) and $param["QueueType"] !== null) {
            $this->QueueType = $param["QueueType"];
        }

        if (array_key_exists("HybridElasticStatus",$param) and $param["HybridElasticStatus"] !== null) {
            $this->HybridElasticStatus = $param["HybridElasticStatus"];
        }

        if (array_key_exists("MaxElasticCu",$param) and $param["MaxElasticCu"] !== null) {
            $this->MaxElasticCu = $param["MaxElasticCu"];
        }
    }
}
