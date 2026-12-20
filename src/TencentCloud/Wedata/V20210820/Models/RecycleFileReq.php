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
namespace TencentCloud\Wedata\V20210820\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 回收站文件通用请求
 *
 * @method string getItemId() 获取文件id
 * @method void setItemId(string $ItemId) 设置文件id
 * @method string getItemName() 获取文件名
 * @method void setItemName(string $ItemName) 设置文件名
 * @method string getItemType() 获取文件类型
 * @method void setItemType(string $ItemType) 设置文件类型
 * @method string getSourceType() 获取业务来源类型
 * @method void setSourceType(string $SourceType) 设置业务来源类型
 * @method string getCodeStudioWorkspaceId() 获取工作空间id
 * @method void setCodeStudioWorkspaceId(string $CodeStudioWorkspaceId) 设置工作空间id
 * @method string getAccessScope() 获取权限范围
 * @method void setAccessScope(string $AccessScope) 设置权限范围
 * @method string getParentFolderId() 获取父目录ID
 * @method void setParentFolderId(string $ParentFolderId) 设置父目录ID
 * @method string getTrashPath() 获取回收站中的路径
 * @method void setTrashPath(string $TrashPath) 设置回收站中的路径
 * @method string getTargetSourceType() 获取恢复：目标文件夹来源类型
 * @method void setTargetSourceType(string $TargetSourceType) 设置恢复：目标文件夹来源类型
 */
class RecycleFileReq extends AbstractModel
{
    /**
     * @var string 文件id
     */
    public $ItemId;

    /**
     * @var string 文件名
     */
    public $ItemName;

    /**
     * @var string 文件类型
     */
    public $ItemType;

    /**
     * @var string 业务来源类型
     */
    public $SourceType;

    /**
     * @var string 工作空间id
     */
    public $CodeStudioWorkspaceId;

    /**
     * @var string 权限范围
     */
    public $AccessScope;

    /**
     * @var string 父目录ID
     */
    public $ParentFolderId;

    /**
     * @var string 回收站中的路径
     */
    public $TrashPath;

    /**
     * @var string 恢复：目标文件夹来源类型
     */
    public $TargetSourceType;

    /**
     * @param string $ItemId 文件id
     * @param string $ItemName 文件名
     * @param string $ItemType 文件类型
     * @param string $SourceType 业务来源类型
     * @param string $CodeStudioWorkspaceId 工作空间id
     * @param string $AccessScope 权限范围
     * @param string $ParentFolderId 父目录ID
     * @param string $TrashPath 回收站中的路径
     * @param string $TargetSourceType 恢复：目标文件夹来源类型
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
        if (array_key_exists("ItemId",$param) and $param["ItemId"] !== null) {
            $this->ItemId = $param["ItemId"];
        }

        if (array_key_exists("ItemName",$param) and $param["ItemName"] !== null) {
            $this->ItemName = $param["ItemName"];
        }

        if (array_key_exists("ItemType",$param) and $param["ItemType"] !== null) {
            $this->ItemType = $param["ItemType"];
        }

        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }

        if (array_key_exists("CodeStudioWorkspaceId",$param) and $param["CodeStudioWorkspaceId"] !== null) {
            $this->CodeStudioWorkspaceId = $param["CodeStudioWorkspaceId"];
        }

        if (array_key_exists("AccessScope",$param) and $param["AccessScope"] !== null) {
            $this->AccessScope = $param["AccessScope"];
        }

        if (array_key_exists("ParentFolderId",$param) and $param["ParentFolderId"] !== null) {
            $this->ParentFolderId = $param["ParentFolderId"];
        }

        if (array_key_exists("TrashPath",$param) and $param["TrashPath"] !== null) {
            $this->TrashPath = $param["TrashPath"];
        }

        if (array_key_exists("TargetSourceType",$param) and $param["TargetSourceType"] !== null) {
            $this->TargetSourceType = $param["TargetSourceType"];
        }
    }
}
