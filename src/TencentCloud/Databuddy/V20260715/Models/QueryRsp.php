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
 * SQL脚本详情返回
 *
 * @method string getAppId() 获取<p>应用ID</p>
 * @method void setAppId(string $AppId) 设置<p>应用ID</p>
 * @method string getCreateTime() 获取<p>创建时间戳(毫秒)</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间戳(毫秒)</p>
 * @method string getCreateUserUin() 获取<p>SQL脚本创建人UIN</p>
 * @method void setCreateUserUin(string $CreateUserUin) 设置<p>SQL脚本创建人UIN</p>
 * @method string getInchargeUserUin() 获取<p>SQL脚本负责人UIN</p>
 * @method void setInchargeUserUin(string $InchargeUserUin) 设置<p>SQL脚本负责人UIN</p>
 * @method string getParentFolderId() 获取<p>父文件夹ID，根目录为空</p>
 * @method void setParentFolderId(string $ParentFolderId) 设置<p>父文件夹ID，根目录为空</p>
 * @method string getPath() 获取<p>节点全路径，由各节点名称组成，如 /aaa/bbb/ccc.sql</p>
 * @method void setPath(string $Path) 设置<p>节点全路径，由各节点名称组成，如 /aaa/bbb/ccc.sql</p>
 * @method string getPermissions() 获取<p>权限信息</p>
 * @method void setPermissions(string $Permissions) 设置<p>权限信息</p>
 * @method QueryConfig getQueryConfig() 获取<p>SQL脚本配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setQueryConfig(QueryConfig $QueryConfig) 设置<p>SQL脚本配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getQueryId() 获取<p>SQL脚本ID</p>
 * @method void setQueryId(string $QueryId) 设置<p>SQL脚本ID</p>
 * @method string getQueryName() 获取<p>SQL脚本名称</p>
 * @method void setQueryName(string $QueryName) 设置<p>SQL脚本名称</p>
 * @method boolean getReleaseStatus() 获取<p>是否已发布</p>
 * @method void setReleaseStatus(boolean $ReleaseStatus) 设置<p>是否已发布</p>
 * @method string getStatus() 获取<p>状态：active(活跃) 或 deleted(已删除)</p>
 * @method void setStatus(string $Status) 设置<p>状态：active(活跃) 或 deleted(已删除)</p>
 * @method QueryStorage getStorage() 获取<p>SQL脚本存储信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStorage(QueryStorage $Storage) 设置<p>SQL脚本存储信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUpdateTime() 获取<p>更新时间戳(毫秒)</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>更新时间戳(毫秒)</p>
 * @method string getUpdateUserUin() 获取<p>SQL脚本最近一次操作人UIN</p>
 * @method void setUpdateUserUin(string $UpdateUserUin) 设置<p>SQL脚本最近一次操作人UIN</p>
 * @method string getWorkspaceId() 获取<p>工作空间ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID</p>
 */
class QueryRsp extends AbstractModel
{
    /**
     * @var string <p>应用ID</p>
     */
    public $AppId;

    /**
     * @var string <p>创建时间戳(毫秒)</p>
     */
    public $CreateTime;

    /**
     * @var string <p>SQL脚本创建人UIN</p>
     */
    public $CreateUserUin;

    /**
     * @var string <p>SQL脚本负责人UIN</p>
     */
    public $InchargeUserUin;

    /**
     * @var string <p>父文件夹ID，根目录为空</p>
     */
    public $ParentFolderId;

    /**
     * @var string <p>节点全路径，由各节点名称组成，如 /aaa/bbb/ccc.sql</p>
     */
    public $Path;

    /**
     * @var string <p>权限信息</p>
     */
    public $Permissions;

    /**
     * @var QueryConfig <p>SQL脚本配置</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $QueryConfig;

    /**
     * @var string <p>SQL脚本ID</p>
     */
    public $QueryId;

    /**
     * @var string <p>SQL脚本名称</p>
     */
    public $QueryName;

    /**
     * @var boolean <p>是否已发布</p>
     */
    public $ReleaseStatus;

    /**
     * @var string <p>状态：active(活跃) 或 deleted(已删除)</p>
     */
    public $Status;

    /**
     * @var QueryStorage <p>SQL脚本存储信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Storage;

    /**
     * @var string <p>更新时间戳(毫秒)</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>SQL脚本最近一次操作人UIN</p>
     */
    public $UpdateUserUin;

    /**
     * @var string <p>工作空间ID</p>
     */
    public $WorkspaceId;

    /**
     * @param string $AppId <p>应用ID</p>
     * @param string $CreateTime <p>创建时间戳(毫秒)</p>
     * @param string $CreateUserUin <p>SQL脚本创建人UIN</p>
     * @param string $InchargeUserUin <p>SQL脚本负责人UIN</p>
     * @param string $ParentFolderId <p>父文件夹ID，根目录为空</p>
     * @param string $Path <p>节点全路径，由各节点名称组成，如 /aaa/bbb/ccc.sql</p>
     * @param string $Permissions <p>权限信息</p>
     * @param QueryConfig $QueryConfig <p>SQL脚本配置</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $QueryId <p>SQL脚本ID</p>
     * @param string $QueryName <p>SQL脚本名称</p>
     * @param boolean $ReleaseStatus <p>是否已发布</p>
     * @param string $Status <p>状态：active(活跃) 或 deleted(已删除)</p>
     * @param QueryStorage $Storage <p>SQL脚本存储信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UpdateTime <p>更新时间戳(毫秒)</p>
     * @param string $UpdateUserUin <p>SQL脚本最近一次操作人UIN</p>
     * @param string $WorkspaceId <p>工作空间ID</p>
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
        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("CreateUserUin",$param) and $param["CreateUserUin"] !== null) {
            $this->CreateUserUin = $param["CreateUserUin"];
        }

        if (array_key_exists("InchargeUserUin",$param) and $param["InchargeUserUin"] !== null) {
            $this->InchargeUserUin = $param["InchargeUserUin"];
        }

        if (array_key_exists("ParentFolderId",$param) and $param["ParentFolderId"] !== null) {
            $this->ParentFolderId = $param["ParentFolderId"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("Permissions",$param) and $param["Permissions"] !== null) {
            $this->Permissions = $param["Permissions"];
        }

        if (array_key_exists("QueryConfig",$param) and $param["QueryConfig"] !== null) {
            $this->QueryConfig = new QueryConfig();
            $this->QueryConfig->deserialize($param["QueryConfig"]);
        }

        if (array_key_exists("QueryId",$param) and $param["QueryId"] !== null) {
            $this->QueryId = $param["QueryId"];
        }

        if (array_key_exists("QueryName",$param) and $param["QueryName"] !== null) {
            $this->QueryName = $param["QueryName"];
        }

        if (array_key_exists("ReleaseStatus",$param) and $param["ReleaseStatus"] !== null) {
            $this->ReleaseStatus = $param["ReleaseStatus"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Storage",$param) and $param["Storage"] !== null) {
            $this->Storage = new QueryStorage();
            $this->Storage->deserialize($param["Storage"]);
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("UpdateUserUin",$param) and $param["UpdateUserUin"] !== null) {
            $this->UpdateUserUin = $param["UpdateUserUin"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }
    }
}
