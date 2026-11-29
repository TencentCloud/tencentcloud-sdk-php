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
 * GetAssetTags请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间ID（必填）</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID（必填）</p>
 * @method array getQueryItems() 获取<p>批量查询项列表（必填），每项指定资产类型和资产ID</p>
 * @method void setQueryItems(array $QueryItems) 设置<p>批量查询项列表（必填），每项指定资产类型和资产ID</p>
 */
class GetAssetTagsRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间ID（必填）</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>批量查询项列表（必填），每项指定资产类型和资产ID</p>
     */
    public $QueryItems;

    /**
     * @param string $WorkspaceId <p>工作空间ID（必填）</p>
     * @param array $QueryItems <p>批量查询项列表（必填），每项指定资产类型和资产ID</p>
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

        if (array_key_exists("QueryItems",$param) and $param["QueryItems"] !== null) {
            $this->QueryItems = [];
            foreach ($param["QueryItems"] as $key => $value){
                $obj = new AssetItem();
                $obj->deserialize($value);
                array_push($this->QueryItems, $obj);
            }
        }
    }
}
