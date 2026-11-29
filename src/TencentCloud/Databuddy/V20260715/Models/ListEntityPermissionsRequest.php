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
 * ListEntityPermissions请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID</p>
 * @method string getEntityId() 获取<p>实体ID，目标资源的唯一标识，与 EntityType 对应；可通过对应资源类型的列表接口获取，如工作流可通过 ListWorkflows、文件/文件夹可通过 ListFiles、数据连接可通过 ListConnections、仪表盘可通过 ListDashboards、计算资源可通过 ListComputes、离线接入任务可通过 ListBatchIngestionTasks 获取。</p>
 * @method void setEntityId(string $EntityId) 设置<p>实体ID，目标资源的唯一标识，与 EntityType 对应；可通过对应资源类型的列表接口获取，如工作流可通过 ListWorkflows、文件/文件夹可通过 ListFiles、数据连接可通过 ListConnections、仪表盘可通过 ListDashboards、计算资源可通过 ListComputes、离线接入任务可通过 ListBatchIngestionTasks 获取。</p>
 * @method string getEntityType() 获取<p>实体类型。取值范围可通过 ListEntityTypeMetas 接口查询（返回当前工作空间支持的全部实体类型），常见取值如 WORKFLOW（工作流）、FOLDER（文件夹）、FILE（文件）、DASHBOARD（仪表盘）等。</p><p>传入取值范围外的类型时，接口返回空列表而非报错。</p>
 * @method void setEntityType(string $EntityType) 设置<p>实体类型。取值范围可通过 ListEntityTypeMetas 接口查询（返回当前工作空间支持的全部实体类型），常见取值如 WORKFLOW（工作流）、FOLDER（文件夹）、FILE（文件）、DASHBOARD（仪表盘）等。</p><p>传入取值范围外的类型时，接口返回空列表而非报错。</p>
 * @method integer getPageNumber() 获取<p>页码，默认1，小于1时按1处理</p>
 * @method void setPageNumber(integer $PageNumber) 设置<p>页码，默认1，小于1时按1处理</p>
 * @method integer getPageSize() 获取<p>每页数量，默认10，取值范围为 [10,200]，越界时自动收敛到边界值</p>
 * @method void setPageSize(integer $PageSize) 设置<p>每页数量，默认10，取值范围为 [10,200]，越界时自动收敛到边界值</p>
 */
class ListEntityPermissionsRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间ID</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>实体ID，目标资源的唯一标识，与 EntityType 对应；可通过对应资源类型的列表接口获取，如工作流可通过 ListWorkflows、文件/文件夹可通过 ListFiles、数据连接可通过 ListConnections、仪表盘可通过 ListDashboards、计算资源可通过 ListComputes、离线接入任务可通过 ListBatchIngestionTasks 获取。</p>
     */
    public $EntityId;

    /**
     * @var string <p>实体类型。取值范围可通过 ListEntityTypeMetas 接口查询（返回当前工作空间支持的全部实体类型），常见取值如 WORKFLOW（工作流）、FOLDER（文件夹）、FILE（文件）、DASHBOARD（仪表盘）等。</p><p>传入取值范围外的类型时，接口返回空列表而非报错。</p>
     */
    public $EntityType;

    /**
     * @var integer <p>页码，默认1，小于1时按1处理</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>每页数量，默认10，取值范围为 [10,200]，越界时自动收敛到边界值</p>
     */
    public $PageSize;

    /**
     * @param string $WorkspaceId <p>工作空间ID</p>
     * @param string $EntityId <p>实体ID，目标资源的唯一标识，与 EntityType 对应；可通过对应资源类型的列表接口获取，如工作流可通过 ListWorkflows、文件/文件夹可通过 ListFiles、数据连接可通过 ListConnections、仪表盘可通过 ListDashboards、计算资源可通过 ListComputes、离线接入任务可通过 ListBatchIngestionTasks 获取。</p>
     * @param string $EntityType <p>实体类型。取值范围可通过 ListEntityTypeMetas 接口查询（返回当前工作空间支持的全部实体类型），常见取值如 WORKFLOW（工作流）、FOLDER（文件夹）、FILE（文件）、DASHBOARD（仪表盘）等。</p><p>传入取值范围外的类型时，接口返回空列表而非报错。</p>
     * @param integer $PageNumber <p>页码，默认1，小于1时按1处理</p>
     * @param integer $PageSize <p>每页数量，默认10，取值范围为 [10,200]，越界时自动收敛到边界值</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("EntityId",$param) and $param["EntityId"] !== null) {
            $this->EntityId = $param["EntityId"];
        }

        if (array_key_exists("EntityType",$param) and $param["EntityType"] !== null) {
            $this->EntityType = $param["EntityType"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }
    }
}
