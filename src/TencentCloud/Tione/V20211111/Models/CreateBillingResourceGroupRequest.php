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
 * CreateBillingResourceGroup请求参数结构体
 *
 * @method string getName() 获取<p>资源组名称<br>注意：此字段仅支持英文、数字、下划线 _、短横 -，只能以英文、数字开头，长度为60个字<br>注意：此字段相同地域相同资源组类型下不可同名。</p>
 * @method void setName(string $Name) 设置<p>资源组名称<br>注意：此字段仅支持英文、数字、下划线 _、短横 -，只能以英文、数字开头，长度为60个字<br>注意：此字段相同地域相同资源组类型下不可同名。</p>
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method string getType() 获取<p>资源组类型;<br>枚举值:<br>空: 通用, TRAIN: 训练, INFERENCE: 推理</p>
 * @method void setType(string $Type) 设置<p>资源组类型;<br>枚举值:<br>空: 通用, TRAIN: 训练, INFERENCE: 推理</p>
 * @method array getTagSet() 获取<p>资源组标签列表<br>注意：此字段从腾讯云标签服务获取。</p>
 * @method void setTagSet(array $TagSet) 设置<p>资源组标签列表<br>注意：此字段从腾讯云标签服务获取。</p>
 * @method string getSWType() 获取<p>纳管资源组类型，可填空、NORMAL、SW</p>
 * @method void setSWType(string $SWType) 设置<p>纳管资源组类型，可填空、NORMAL、SW</p>
 * @method string getScheduleStrategy() 获取<p>调度策略</p>
 * @method void setScheduleStrategy(string $ScheduleStrategy) 设置<p>调度策略</p>
 * @method boolean getGpuPackageEnabled() 获取<p>是否限制GPU按比例申请资源</p>
 * @method void setGpuPackageEnabled(boolean $GpuPackageEnabled) 设置<p>是否限制GPU按比例申请资源</p>
 * @method array getSupervisorUins() 获取<p>资源组负责人</p>
 * @method void setSupervisorUins(array $SupervisorUins) 设置<p>资源组负责人</p>
 * @method array getResourceLendingScopes() 获取<p>资源出借范围</p>
 * @method void setResourceLendingScopes(array $ResourceLendingScopes) 设置<p>资源出借范围</p>
 * @method boolean getIsHotBackupResourceGroup() 获取<p>是否热备资源组</p>
 * @method void setIsHotBackupResourceGroup(boolean $IsHotBackupResourceGroup) 设置<p>是否热备资源组</p>
 * @method array getAttachedWorkspaceIds() 获取<p>需要关联的工作空间ID列表</p>
 * @method void setAttachedWorkspaceIds(array $AttachedWorkspaceIds) 设置<p>需要关联的工作空间ID列表</p>
 * @method boolean getSpaceEditEnabled() 获取<p>是否启用空间编辑, true-启用，false-禁用</p>
 * @method void setSpaceEditEnabled(boolean $SpaceEditEnabled) 设置<p>是否启用空间编辑, true-启用，false-禁用</p>
 * @method string getVpcId() 获取<p>第三方资源组关联的VpcId</p>
 * @method void setVpcId(string $VpcId) 设置<p>第三方资源组关联的VpcId</p>
 * @method string getSubnetId() 获取<p>第三方资源组关联的子网ID</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>第三方资源组关联的子网ID</p>
 * @method string getResourceMode() 获取<p>资源组节点来源类型</p><p>枚举值：</p><ul><li>TIDE： 潮汐</li><li>EXCLUSIVE： 独占</li></ul>
 * @method void setResourceMode(string $ResourceMode) 设置<p>资源组节点来源类型</p><p>枚举值：</p><ul><li>TIDE： 潮汐</li><li>EXCLUSIVE： 独占</li></ul>
 * @method string getScheduleStrategyMode() 获取<p>调度策略模式：form=表单模式，json=JSON模式；不传默认 json</p><p>枚举值：</p><ul><li>form： 表单模式</li><li>json： JSON模式</li></ul>
 * @method void setScheduleStrategyMode(string $ScheduleStrategyMode) 设置<p>调度策略模式：form=表单模式，json=JSON模式；不传默认 json</p><p>枚举值：</p><ul><li>form： 表单模式</li><li>json： JSON模式</li></ul>
 * @method ScheduleStrategyForm getScheduleStrategyForm() 获取<p>表单模式调度策略参数</p>
 * @method void setScheduleStrategyForm(ScheduleStrategyForm $ScheduleStrategyForm) 设置<p>表单模式调度策略参数</p>
 */
class CreateBillingResourceGroupRequest extends AbstractModel
{
    /**
     * @var string <p>资源组名称<br>注意：此字段仅支持英文、数字、下划线 _、短横 -，只能以英文、数字开头，长度为60个字<br>注意：此字段相同地域相同资源组类型下不可同名。</p>
     */
    public $Name;

    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var string <p>资源组类型;<br>枚举值:<br>空: 通用, TRAIN: 训练, INFERENCE: 推理</p>
     */
    public $Type;

    /**
     * @var array <p>资源组标签列表<br>注意：此字段从腾讯云标签服务获取。</p>
     */
    public $TagSet;

    /**
     * @var string <p>纳管资源组类型，可填空、NORMAL、SW</p>
     */
    public $SWType;

    /**
     * @var string <p>调度策略</p>
     */
    public $ScheduleStrategy;

    /**
     * @var boolean <p>是否限制GPU按比例申请资源</p>
     */
    public $GpuPackageEnabled;

    /**
     * @var array <p>资源组负责人</p>
     */
    public $SupervisorUins;

    /**
     * @var array <p>资源出借范围</p>
     */
    public $ResourceLendingScopes;

    /**
     * @var boolean <p>是否热备资源组</p>
     */
    public $IsHotBackupResourceGroup;

    /**
     * @var array <p>需要关联的工作空间ID列表</p>
     */
    public $AttachedWorkspaceIds;

    /**
     * @var boolean <p>是否启用空间编辑, true-启用，false-禁用</p>
     */
    public $SpaceEditEnabled;

    /**
     * @var string <p>第三方资源组关联的VpcId</p>
     */
    public $VpcId;

    /**
     * @var string <p>第三方资源组关联的子网ID</p>
     */
    public $SubnetId;

    /**
     * @var string <p>资源组节点来源类型</p><p>枚举值：</p><ul><li>TIDE： 潮汐</li><li>EXCLUSIVE： 独占</li></ul>
     */
    public $ResourceMode;

    /**
     * @var string <p>调度策略模式：form=表单模式，json=JSON模式；不传默认 json</p><p>枚举值：</p><ul><li>form： 表单模式</li><li>json： JSON模式</li></ul>
     */
    public $ScheduleStrategyMode;

    /**
     * @var ScheduleStrategyForm <p>表单模式调度策略参数</p>
     */
    public $ScheduleStrategyForm;

    /**
     * @param string $Name <p>资源组名称<br>注意：此字段仅支持英文、数字、下划线 _、短横 -，只能以英文、数字开头，长度为60个字<br>注意：此字段相同地域相同资源组类型下不可同名。</p>
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param string $Type <p>资源组类型;<br>枚举值:<br>空: 通用, TRAIN: 训练, INFERENCE: 推理</p>
     * @param array $TagSet <p>资源组标签列表<br>注意：此字段从腾讯云标签服务获取。</p>
     * @param string $SWType <p>纳管资源组类型，可填空、NORMAL、SW</p>
     * @param string $ScheduleStrategy <p>调度策略</p>
     * @param boolean $GpuPackageEnabled <p>是否限制GPU按比例申请资源</p>
     * @param array $SupervisorUins <p>资源组负责人</p>
     * @param array $ResourceLendingScopes <p>资源出借范围</p>
     * @param boolean $IsHotBackupResourceGroup <p>是否热备资源组</p>
     * @param array $AttachedWorkspaceIds <p>需要关联的工作空间ID列表</p>
     * @param boolean $SpaceEditEnabled <p>是否启用空间编辑, true-启用，false-禁用</p>
     * @param string $VpcId <p>第三方资源组关联的VpcId</p>
     * @param string $SubnetId <p>第三方资源组关联的子网ID</p>
     * @param string $ResourceMode <p>资源组节点来源类型</p><p>枚举值：</p><ul><li>TIDE： 潮汐</li><li>EXCLUSIVE： 独占</li></ul>
     * @param string $ScheduleStrategyMode <p>调度策略模式：form=表单模式，json=JSON模式；不传默认 json</p><p>枚举值：</p><ul><li>form： 表单模式</li><li>json： JSON模式</li></ul>
     * @param ScheduleStrategyForm $ScheduleStrategyForm <p>表单模式调度策略参数</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("TagSet",$param) and $param["TagSet"] !== null) {
            $this->TagSet = [];
            foreach ($param["TagSet"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->TagSet, $obj);
            }
        }

        if (array_key_exists("SWType",$param) and $param["SWType"] !== null) {
            $this->SWType = $param["SWType"];
        }

        if (array_key_exists("ScheduleStrategy",$param) and $param["ScheduleStrategy"] !== null) {
            $this->ScheduleStrategy = $param["ScheduleStrategy"];
        }

        if (array_key_exists("GpuPackageEnabled",$param) and $param["GpuPackageEnabled"] !== null) {
            $this->GpuPackageEnabled = $param["GpuPackageEnabled"];
        }

        if (array_key_exists("SupervisorUins",$param) and $param["SupervisorUins"] !== null) {
            $this->SupervisorUins = $param["SupervisorUins"];
        }

        if (array_key_exists("ResourceLendingScopes",$param) and $param["ResourceLendingScopes"] !== null) {
            $this->ResourceLendingScopes = $param["ResourceLendingScopes"];
        }

        if (array_key_exists("IsHotBackupResourceGroup",$param) and $param["IsHotBackupResourceGroup"] !== null) {
            $this->IsHotBackupResourceGroup = $param["IsHotBackupResourceGroup"];
        }

        if (array_key_exists("AttachedWorkspaceIds",$param) and $param["AttachedWorkspaceIds"] !== null) {
            $this->AttachedWorkspaceIds = $param["AttachedWorkspaceIds"];
        }

        if (array_key_exists("SpaceEditEnabled",$param) and $param["SpaceEditEnabled"] !== null) {
            $this->SpaceEditEnabled = $param["SpaceEditEnabled"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("ResourceMode",$param) and $param["ResourceMode"] !== null) {
            $this->ResourceMode = $param["ResourceMode"];
        }

        if (array_key_exists("ScheduleStrategyMode",$param) and $param["ScheduleStrategyMode"] !== null) {
            $this->ScheduleStrategyMode = $param["ScheduleStrategyMode"];
        }

        if (array_key_exists("ScheduleStrategyForm",$param) and $param["ScheduleStrategyForm"] !== null) {
            $this->ScheduleStrategyForm = new ScheduleStrategyForm();
            $this->ScheduleStrategyForm->deserialize($param["ScheduleStrategyForm"]);
        }
    }
}
