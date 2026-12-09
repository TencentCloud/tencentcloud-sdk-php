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
namespace TencentCloud\Oceanus\V20190422\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 工作空间详情
 *
 * @method string getSerialId() 获取<p>工作空间 SerialId</p>
 * @method void setSerialId(string $SerialId) 设置<p>工作空间 SerialId</p>
 * @method integer getAppId() 获取<p>用户 APPID</p>
 * @method void setAppId(integer $AppId) 设置<p>用户 APPID</p>
 * @method string getOwnerUin() 获取<p>主账号 UIN</p>
 * @method void setOwnerUin(string $OwnerUin) 设置<p>主账号 UIN</p>
 * @method string getCreatorUin() 获取<p>创建者 UIN</p>
 * @method void setCreatorUin(string $CreatorUin) 设置<p>创建者 UIN</p>
 * @method string getWorkSpaceName() 获取<p>工作空间名称</p>
 * @method void setWorkSpaceName(string $WorkSpaceName) 设置<p>工作空间名称</p>
 * @method string getRegion() 获取<p>区域</p>
 * @method void setRegion(string $Region) 设置<p>区域</p>
 * @method string getCreateTime() 获取<p>创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间</p>
 * @method string getUpdateTime() 获取<p>更新时间</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>更新时间</p>
 * @method integer getStatus() 获取<p>1 未初始化 2 可用  -1 已删除</p>
 * @method void setStatus(integer $Status) 设置<p>1 未初始化 2 可用  -1 已删除</p>
 * @method string getDescription() 获取<p>工作空间描述</p>
 * @method void setDescription(string $Description) 设置<p>工作空间描述</p>
 * @method array getClusterGroupSetItem() 获取<p>工作空间包含集群信息</p>
 * @method void setClusterGroupSetItem(array $ClusterGroupSetItem) 设置<p>工作空间包含集群信息</p>
 * @method array getRoleAuth() 获取<p>工作空间角色的信息</p>
 * @method void setRoleAuth(array $RoleAuth) 设置<p>工作空间角色的信息</p>
 * @method integer getRoleAuthCount() 获取<p>工作空间成员数量</p>
 * @method void setRoleAuthCount(integer $RoleAuthCount) 设置<p>工作空间成员数量</p>
 * @method string getWorkSpaceId() 获取<p>工作空间 SerialId</p>
 * @method void setWorkSpaceId(string $WorkSpaceId) 设置<p>工作空间 SerialId</p>
 * @method integer getJobsCount() 获取<p>1</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setJobsCount(integer $JobsCount) 设置<p>1</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTags() 获取<p>空间标签</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTags(array $Tags) 设置<p>空间标签</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class WorkSpaceSetItem extends AbstractModel
{
    /**
     * @var string <p>工作空间 SerialId</p>
     */
    public $SerialId;

    /**
     * @var integer <p>用户 APPID</p>
     */
    public $AppId;

    /**
     * @var string <p>主账号 UIN</p>
     */
    public $OwnerUin;

    /**
     * @var string <p>创建者 UIN</p>
     */
    public $CreatorUin;

    /**
     * @var string <p>工作空间名称</p>
     */
    public $WorkSpaceName;

    /**
     * @var string <p>区域</p>
     */
    public $Region;

    /**
     * @var string <p>创建时间</p>
     */
    public $CreateTime;

    /**
     * @var string <p>更新时间</p>
     */
    public $UpdateTime;

    /**
     * @var integer <p>1 未初始化 2 可用  -1 已删除</p>
     */
    public $Status;

    /**
     * @var string <p>工作空间描述</p>
     */
    public $Description;

    /**
     * @var array <p>工作空间包含集群信息</p>
     */
    public $ClusterGroupSetItem;

    /**
     * @var array <p>工作空间角色的信息</p>
     */
    public $RoleAuth;

    /**
     * @var integer <p>工作空间成员数量</p>
     */
    public $RoleAuthCount;

    /**
     * @var string <p>工作空间 SerialId</p>
     */
    public $WorkSpaceId;

    /**
     * @var integer <p>1</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $JobsCount;

    /**
     * @var array <p>空间标签</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Tags;

    /**
     * @param string $SerialId <p>工作空间 SerialId</p>
     * @param integer $AppId <p>用户 APPID</p>
     * @param string $OwnerUin <p>主账号 UIN</p>
     * @param string $CreatorUin <p>创建者 UIN</p>
     * @param string $WorkSpaceName <p>工作空间名称</p>
     * @param string $Region <p>区域</p>
     * @param string $CreateTime <p>创建时间</p>
     * @param string $UpdateTime <p>更新时间</p>
     * @param integer $Status <p>1 未初始化 2 可用  -1 已删除</p>
     * @param string $Description <p>工作空间描述</p>
     * @param array $ClusterGroupSetItem <p>工作空间包含集群信息</p>
     * @param array $RoleAuth <p>工作空间角色的信息</p>
     * @param integer $RoleAuthCount <p>工作空间成员数量</p>
     * @param string $WorkSpaceId <p>工作空间 SerialId</p>
     * @param integer $JobsCount <p>1</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Tags <p>空间标签</p>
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
        if (array_key_exists("SerialId",$param) and $param["SerialId"] !== null) {
            $this->SerialId = $param["SerialId"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }

        if (array_key_exists("CreatorUin",$param) and $param["CreatorUin"] !== null) {
            $this->CreatorUin = $param["CreatorUin"];
        }

        if (array_key_exists("WorkSpaceName",$param) and $param["WorkSpaceName"] !== null) {
            $this->WorkSpaceName = $param["WorkSpaceName"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ClusterGroupSetItem",$param) and $param["ClusterGroupSetItem"] !== null) {
            $this->ClusterGroupSetItem = [];
            foreach ($param["ClusterGroupSetItem"] as $key => $value){
                $obj = new ClusterGroupSetItem();
                $obj->deserialize($value);
                array_push($this->ClusterGroupSetItem, $obj);
            }
        }

        if (array_key_exists("RoleAuth",$param) and $param["RoleAuth"] !== null) {
            $this->RoleAuth = [];
            foreach ($param["RoleAuth"] as $key => $value){
                $obj = new RoleAuth();
                $obj->deserialize($value);
                array_push($this->RoleAuth, $obj);
            }
        }

        if (array_key_exists("RoleAuthCount",$param) and $param["RoleAuthCount"] !== null) {
            $this->RoleAuthCount = $param["RoleAuthCount"];
        }

        if (array_key_exists("WorkSpaceId",$param) and $param["WorkSpaceId"] !== null) {
            $this->WorkSpaceId = $param["WorkSpaceId"];
        }

        if (array_key_exists("JobsCount",$param) and $param["JobsCount"] !== null) {
            $this->JobsCount = $param["JobsCount"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
