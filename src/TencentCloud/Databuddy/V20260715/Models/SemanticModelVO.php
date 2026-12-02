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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 语义模型
 *
 * @method string getId() 获取ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setId(string $Id) 设置ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取标识
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置标识
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDescription() 获取描述
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDescription(string $Description) 设置描述
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLabel() 获取名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLabel(string $Label) 设置名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMetadataStatus() 获取元数据状态: 3-草稿 1-已发布 2-已下线
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetadataStatus(integer $MetadataStatus) 设置元数据状态: 3-草稿 1-已发布 2-已下线
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getOwnerId() 获取负责人ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOwnerId(string $OwnerId) 设置负责人ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getOwnerName() 获取负责人
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOwnerName(string $OwnerName) 设置负责人
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getRelatedMetricIdList() 获取关联指标ID列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRelatedMetricIdList(array $RelatedMetricIdList) 设置关联指标ID列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getRelatedMetricList() 获取关联指标列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRelatedMetricList(array $RelatedMetricList) 设置关联指标列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method SourceVO getMainNode() 获取主节点
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMainNode(SourceVO $MainNode) 设置主节点
注意：此字段可能返回 null，表示取不到有效值。
 * @method NodeTreeVO getNodeTree() 获取节点树
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNodeTree(NodeTreeVO $NodeTree) 设置节点树
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPublishUserId() 获取发布人ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPublishUserId(string $PublishUserId) 设置发布人ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPublishUserName() 获取发布人
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPublishUserName(string $PublishUserName) 设置发布人
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPublishTime() 获取发布时间（毫秒时间戳）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPublishTime(string $PublishTime) 设置发布时间（毫秒时间戳）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTenantId() 获取应用ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTenantId(string $TenantId) 设置应用ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getOwnerUserId() 获取主账号ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOwnerUserId(string $OwnerUserId) 设置主账号ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUserId() 获取子账号ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUserId(string $UserId) 设置子账号ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUniqueId() 获取唯一ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUniqueId(string $UniqueId) 设置唯一ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getPermissionStatus() 获取读写权限: 0-只读 1-可读写
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPermissionStatus(integer $PermissionStatus) 设置读写权限: 0-只读 1-可读写
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTableList() 获取表列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableList(array $TableList) 设置表列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getYamlId() 获取YAML ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setYamlId(string $YamlId) 设置YAML ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getCreateSourceType() 获取创建来源类型: 0-表单创建 1-YAML创建
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreateSourceType(integer $CreateSourceType) 设置创建来源类型: 0-表单创建 1-YAML创建
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreateUserId() 获取创建人ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreateUserId(string $CreateUserId) 设置创建人ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreateUserName() 获取创建人
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreateUserName(string $CreateUserName) 设置创建人
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreateTime() 获取创建时间（毫秒时间戳）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreateTime(string $CreateTime) 设置创建时间（毫秒时间戳）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUpdateUserId() 获取更新人ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUpdateUserId(string $UpdateUserId) 设置更新人ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUpdateUserName() 获取更新人
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUpdateUserName(string $UpdateUserName) 设置更新人
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUpdateTime() 获取更新时间（毫秒时间戳）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUpdateTime(string $UpdateTime) 设置更新时间（毫秒时间戳）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getWorkspaceId() 获取工作空间ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setWorkspaceId(string $WorkspaceId) 设置工作空间ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getWorkspaceName() 获取工作空间名
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setWorkspaceName(string $WorkspaceName) 设置工作空间名
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCatalogId() 获取目录ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCatalogId(string $CatalogId) 设置目录ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCatalogName() 获取目录名
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCatalogName(string $CatalogName) 设置目录名
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getPermissionPoints() 获取权限点列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPermissionPoints(array $PermissionPoints) 设置权限点列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getRelatedDimensionList() 获取关联维度列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRelatedDimensionList(array $RelatedDimensionList) 设置关联维度列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTags() 获取标签列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTags(array $Tags) 设置标签列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getLogicalViewList() 获取逻辑视图列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLogicalViewList(array $LogicalViewList) 设置逻辑视图列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCatalogSource() 获取<p>目录来源：TCC / SETATS；直连场景为空串</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCatalogSource(string $CatalogSource) 设置<p>目录来源：TCC / SETATS；直连场景为空串</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDatasourceType() 获取主表数据源类型：主表直连时为主表数据源类型（如 MYSQL / DORIS）；主表为逻辑视图时取主逻辑视图的数据源类型；平台接入（METALAKE / SETATS）或无主表时为空串
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasourceType(string $DatasourceType) 设置主表数据源类型：主表直连时为主表数据源类型（如 MYSQL / DORIS）；主表为逻辑视图时取主逻辑视图的数据源类型；平台接入（METALAKE / SETATS）或无主表时为空串
注意：此字段可能返回 null，表示取不到有效值。
 */
class SemanticModelVO extends AbstractModel
{
    /**
     * @var string ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Id;

    /**
     * @var string 标识
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var string 描述
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Description;

    /**
     * @var string 名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Label;

    /**
     * @var integer 元数据状态: 3-草稿 1-已发布 2-已下线
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MetadataStatus;

    /**
     * @var string 负责人ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OwnerId;

    /**
     * @var string 负责人
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OwnerName;

    /**
     * @var array 关联指标ID列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RelatedMetricIdList;

    /**
     * @var array 关联指标列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RelatedMetricList;

    /**
     * @var SourceVO 主节点
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MainNode;

    /**
     * @var NodeTreeVO 节点树
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NodeTree;

    /**
     * @var string 发布人ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PublishUserId;

    /**
     * @var string 发布人
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PublishUserName;

    /**
     * @var string 发布时间（毫秒时间戳）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PublishTime;

    /**
     * @var string 应用ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TenantId;

    /**
     * @var string 主账号ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OwnerUserId;

    /**
     * @var string 子账号ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UserId;

    /**
     * @var string 唯一ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UniqueId;

    /**
     * @var integer 读写权限: 0-只读 1-可读写
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PermissionStatus;

    /**
     * @var array 表列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableList;

    /**
     * @var string YAML ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $YamlId;

    /**
     * @var integer 创建来源类型: 0-表单创建 1-YAML创建
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreateSourceType;

    /**
     * @var string 创建人ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreateUserId;

    /**
     * @var string 创建人
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreateUserName;

    /**
     * @var string 创建时间（毫秒时间戳）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreateTime;

    /**
     * @var string 更新人ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UpdateUserId;

    /**
     * @var string 更新人
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UpdateUserName;

    /**
     * @var string 更新时间（毫秒时间戳）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UpdateTime;

    /**
     * @var string 工作空间ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $WorkspaceId;

    /**
     * @var string 工作空间名
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $WorkspaceName;

    /**
     * @var string 目录ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CatalogId;

    /**
     * @var string 目录名
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CatalogName;

    /**
     * @var array 权限点列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PermissionPoints;

    /**
     * @var array 关联维度列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RelatedDimensionList;

    /**
     * @var array 标签列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Tags;

    /**
     * @var array 逻辑视图列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LogicalViewList;

    /**
     * @var string <p>目录来源：TCC / SETATS；直连场景为空串</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CatalogSource;

    /**
     * @var string 主表数据源类型：主表直连时为主表数据源类型（如 MYSQL / DORIS）；主表为逻辑视图时取主逻辑视图的数据源类型；平台接入（METALAKE / SETATS）或无主表时为空串
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatasourceType;

    /**
     * @param string $Id ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name 标识
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Description 描述
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Label 名称
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $MetadataStatus 元数据状态: 3-草稿 1-已发布 2-已下线
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $OwnerId 负责人ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $OwnerName 负责人
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $RelatedMetricIdList 关联指标ID列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $RelatedMetricList 关联指标列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param SourceVO $MainNode 主节点
注意：此字段可能返回 null，表示取不到有效值。
     * @param NodeTreeVO $NodeTree 节点树
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $PublishUserId 发布人ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $PublishUserName 发布人
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $PublishTime 发布时间（毫秒时间戳）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TenantId 应用ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $OwnerUserId 主账号ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UserId 子账号ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UniqueId 唯一ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $PermissionStatus 读写权限: 0-只读 1-可读写
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $TableList 表列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $YamlId YAML ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $CreateSourceType 创建来源类型: 0-表单创建 1-YAML创建
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreateUserId 创建人ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreateUserName 创建人
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreateTime 创建时间（毫秒时间戳）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UpdateUserId 更新人ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UpdateUserName 更新人
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UpdateTime 更新时间（毫秒时间戳）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $WorkspaceId 工作空间ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $WorkspaceName 工作空间名
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CatalogId 目录ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CatalogName 目录名
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $PermissionPoints 权限点列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $RelatedDimensionList 关联维度列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Tags 标签列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $LogicalViewList 逻辑视图列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CatalogSource <p>目录来源：TCC / SETATS；直连场景为空串</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DatasourceType 主表数据源类型：主表直连时为主表数据源类型（如 MYSQL / DORIS）；主表为逻辑视图时取主逻辑视图的数据源类型；平台接入（METALAKE / SETATS）或无主表时为空串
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("MetadataStatus",$param) and $param["MetadataStatus"] !== null) {
            $this->MetadataStatus = $param["MetadataStatus"];
        }

        if (array_key_exists("OwnerId",$param) and $param["OwnerId"] !== null) {
            $this->OwnerId = $param["OwnerId"];
        }

        if (array_key_exists("OwnerName",$param) and $param["OwnerName"] !== null) {
            $this->OwnerName = $param["OwnerName"];
        }

        if (array_key_exists("RelatedMetricIdList",$param) and $param["RelatedMetricIdList"] !== null) {
            $this->RelatedMetricIdList = $param["RelatedMetricIdList"];
        }

        if (array_key_exists("RelatedMetricList",$param) and $param["RelatedMetricList"] !== null) {
            $this->RelatedMetricList = [];
            foreach ($param["RelatedMetricList"] as $key => $value){
                $obj = new SimpleMetricVO();
                $obj->deserialize($value);
                array_push($this->RelatedMetricList, $obj);
            }
        }

        if (array_key_exists("MainNode",$param) and $param["MainNode"] !== null) {
            $this->MainNode = new SourceVO();
            $this->MainNode->deserialize($param["MainNode"]);
        }

        if (array_key_exists("NodeTree",$param) and $param["NodeTree"] !== null) {
            $this->NodeTree = new NodeTreeVO();
            $this->NodeTree->deserialize($param["NodeTree"]);
        }

        if (array_key_exists("PublishUserId",$param) and $param["PublishUserId"] !== null) {
            $this->PublishUserId = $param["PublishUserId"];
        }

        if (array_key_exists("PublishUserName",$param) and $param["PublishUserName"] !== null) {
            $this->PublishUserName = $param["PublishUserName"];
        }

        if (array_key_exists("PublishTime",$param) and $param["PublishTime"] !== null) {
            $this->PublishTime = $param["PublishTime"];
        }

        if (array_key_exists("TenantId",$param) and $param["TenantId"] !== null) {
            $this->TenantId = $param["TenantId"];
        }

        if (array_key_exists("OwnerUserId",$param) and $param["OwnerUserId"] !== null) {
            $this->OwnerUserId = $param["OwnerUserId"];
        }

        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }

        if (array_key_exists("UniqueId",$param) and $param["UniqueId"] !== null) {
            $this->UniqueId = $param["UniqueId"];
        }

        if (array_key_exists("PermissionStatus",$param) and $param["PermissionStatus"] !== null) {
            $this->PermissionStatus = $param["PermissionStatus"];
        }

        if (array_key_exists("TableList",$param) and $param["TableList"] !== null) {
            $this->TableList = [];
            foreach ($param["TableList"] as $key => $value){
                $obj = new SourceVO();
                $obj->deserialize($value);
                array_push($this->TableList, $obj);
            }
        }

        if (array_key_exists("YamlId",$param) and $param["YamlId"] !== null) {
            $this->YamlId = $param["YamlId"];
        }

        if (array_key_exists("CreateSourceType",$param) and $param["CreateSourceType"] !== null) {
            $this->CreateSourceType = $param["CreateSourceType"];
        }

        if (array_key_exists("CreateUserId",$param) and $param["CreateUserId"] !== null) {
            $this->CreateUserId = $param["CreateUserId"];
        }

        if (array_key_exists("CreateUserName",$param) and $param["CreateUserName"] !== null) {
            $this->CreateUserName = $param["CreateUserName"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateUserId",$param) and $param["UpdateUserId"] !== null) {
            $this->UpdateUserId = $param["UpdateUserId"];
        }

        if (array_key_exists("UpdateUserName",$param) and $param["UpdateUserName"] !== null) {
            $this->UpdateUserName = $param["UpdateUserName"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("WorkspaceName",$param) and $param["WorkspaceName"] !== null) {
            $this->WorkspaceName = $param["WorkspaceName"];
        }

        if (array_key_exists("CatalogId",$param) and $param["CatalogId"] !== null) {
            $this->CatalogId = $param["CatalogId"];
        }

        if (array_key_exists("CatalogName",$param) and $param["CatalogName"] !== null) {
            $this->CatalogName = $param["CatalogName"];
        }

        if (array_key_exists("PermissionPoints",$param) and $param["PermissionPoints"] !== null) {
            $this->PermissionPoints = $param["PermissionPoints"];
        }

        if (array_key_exists("RelatedDimensionList",$param) and $param["RelatedDimensionList"] !== null) {
            $this->RelatedDimensionList = [];
            foreach ($param["RelatedDimensionList"] as $key => $value){
                $obj = new SimpleDimensionVO();
                $obj->deserialize($value);
                array_push($this->RelatedDimensionList, $obj);
            }
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new TagRefVO();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("LogicalViewList",$param) and $param["LogicalViewList"] !== null) {
            $this->LogicalViewList = [];
            foreach ($param["LogicalViewList"] as $key => $value){
                $obj = new SimpleLogicalViewVO();
                $obj->deserialize($value);
                array_push($this->LogicalViewList, $obj);
            }
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }

        if (array_key_exists("DatasourceType",$param) and $param["DatasourceType"] !== null) {
            $this->DatasourceType = $param["DatasourceType"];
        }
    }
}
