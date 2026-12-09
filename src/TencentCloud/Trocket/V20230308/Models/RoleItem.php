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
namespace TencentCloud\Trocket\V20230308\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 角色信息
 *
 * @method string getRoleName() 获取<p>角色名称</p>
 * @method void setRoleName(string $RoleName) 设置<p>角色名称</p>
 * @method boolean getPermRead() 获取<p>是否开启消费</p>
 * @method void setPermRead(boolean $PermRead) 设置<p>是否开启消费</p>
 * @method boolean getPermWrite() 获取<p>是否开启生产</p>
 * @method void setPermWrite(boolean $PermWrite) 设置<p>是否开启生产</p>
 * @method string getAccessKey() 获取<p>Access Key</p>
 * @method void setAccessKey(string $AccessKey) 设置<p>Access Key</p>
 * @method string getSecretKey() 获取<p>Secret Key</p>
 * @method void setSecretKey(string $SecretKey) 设置<p>Secret Key</p>
 * @method string getRemark() 获取<p>备注信息</p>
 * @method void setRemark(string $Remark) 设置<p>备注信息</p>
 * @method integer getCreatedTime() 获取<p>角色的创建时间，<strong>Unix时间戳（毫秒）</strong></p>
 * @method void setCreatedTime(integer $CreatedTime) 设置<p>角色的创建时间，<strong>Unix时间戳（毫秒）</strong></p>
 * @method integer getModifiedTime() 获取<p>角色的更新时间，<strong>Unix时间戳（毫秒）</strong></p>
 * @method void setModifiedTime(integer $ModifiedTime) 设置<p>角色的更新时间，<strong>Unix时间戳（毫秒）</strong></p>
 * @method string getPermType() 获取<p>权限类型，默认按集群授权（Cluster：集群级别；TopicAndGroup：主题&amp;消费组级别）</p>
 * @method void setPermType(string $PermType) 设置<p>权限类型，默认按集群授权（Cluster：集群级别；TopicAndGroup：主题&amp;消费组级别）</p>
 * @method array getDetailedRolePerms() 获取<p>Topic和Group维度权限配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDetailedRolePerms(array $DetailedRolePerms) 设置<p>Topic和Group维度权限配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method ResourcePermVo getTopicPerm() 获取<p>此角色对相关Topic的权限明细</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTopicPerm(ResourcePermVo $TopicPerm) 设置<p>此角色对相关Topic的权限明细</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method ResourcePermVo getGroupPerm() 获取<p>此角色对相关ConsumeGroup的权限明细</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGroupPerm(ResourcePermVo $GroupPerm) 设置<p>此角色对相关ConsumeGroup的权限明细</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class RoleItem extends AbstractModel
{
    /**
     * @var string <p>角色名称</p>
     */
    public $RoleName;

    /**
     * @var boolean <p>是否开启消费</p>
     */
    public $PermRead;

    /**
     * @var boolean <p>是否开启生产</p>
     */
    public $PermWrite;

    /**
     * @var string <p>Access Key</p>
     */
    public $AccessKey;

    /**
     * @var string <p>Secret Key</p>
     */
    public $SecretKey;

    /**
     * @var string <p>备注信息</p>
     */
    public $Remark;

    /**
     * @var integer <p>角色的创建时间，<strong>Unix时间戳（毫秒）</strong></p>
     */
    public $CreatedTime;

    /**
     * @var integer <p>角色的更新时间，<strong>Unix时间戳（毫秒）</strong></p>
     */
    public $ModifiedTime;

    /**
     * @var string <p>权限类型，默认按集群授权（Cluster：集群级别；TopicAndGroup：主题&amp;消费组级别）</p>
     */
    public $PermType;

    /**
     * @var array <p>Topic和Group维度权限配置</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DetailedRolePerms;

    /**
     * @var ResourcePermVo <p>此角色对相关Topic的权限明细</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TopicPerm;

    /**
     * @var ResourcePermVo <p>此角色对相关ConsumeGroup的权限明细</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GroupPerm;

    /**
     * @param string $RoleName <p>角色名称</p>
     * @param boolean $PermRead <p>是否开启消费</p>
     * @param boolean $PermWrite <p>是否开启生产</p>
     * @param string $AccessKey <p>Access Key</p>
     * @param string $SecretKey <p>Secret Key</p>
     * @param string $Remark <p>备注信息</p>
     * @param integer $CreatedTime <p>角色的创建时间，<strong>Unix时间戳（毫秒）</strong></p>
     * @param integer $ModifiedTime <p>角色的更新时间，<strong>Unix时间戳（毫秒）</strong></p>
     * @param string $PermType <p>权限类型，默认按集群授权（Cluster：集群级别；TopicAndGroup：主题&amp;消费组级别）</p>
     * @param array $DetailedRolePerms <p>Topic和Group维度权限配置</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param ResourcePermVo $TopicPerm <p>此角色对相关Topic的权限明细</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param ResourcePermVo $GroupPerm <p>此角色对相关ConsumeGroup的权限明细</p>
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
        if (array_key_exists("RoleName",$param) and $param["RoleName"] !== null) {
            $this->RoleName = $param["RoleName"];
        }

        if (array_key_exists("PermRead",$param) and $param["PermRead"] !== null) {
            $this->PermRead = $param["PermRead"];
        }

        if (array_key_exists("PermWrite",$param) and $param["PermWrite"] !== null) {
            $this->PermWrite = $param["PermWrite"];
        }

        if (array_key_exists("AccessKey",$param) and $param["AccessKey"] !== null) {
            $this->AccessKey = $param["AccessKey"];
        }

        if (array_key_exists("SecretKey",$param) and $param["SecretKey"] !== null) {
            $this->SecretKey = $param["SecretKey"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("ModifiedTime",$param) and $param["ModifiedTime"] !== null) {
            $this->ModifiedTime = $param["ModifiedTime"];
        }

        if (array_key_exists("PermType",$param) and $param["PermType"] !== null) {
            $this->PermType = $param["PermType"];
        }

        if (array_key_exists("DetailedRolePerms",$param) and $param["DetailedRolePerms"] !== null) {
            $this->DetailedRolePerms = [];
            foreach ($param["DetailedRolePerms"] as $key => $value){
                $obj = new DetailedRolePerm();
                $obj->deserialize($value);
                array_push($this->DetailedRolePerms, $obj);
            }
        }

        if (array_key_exists("TopicPerm",$param) and $param["TopicPerm"] !== null) {
            $this->TopicPerm = new ResourcePermVo();
            $this->TopicPerm->deserialize($param["TopicPerm"]);
        }

        if (array_key_exists("GroupPerm",$param) and $param["GroupPerm"] !== null) {
            $this->GroupPerm = new ResourcePermVo();
            $this->GroupPerm->deserialize($param["GroupPerm"]);
        }
    }
}
