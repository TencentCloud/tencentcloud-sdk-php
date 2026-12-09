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
 * ModifyWorkSpace请求参数结构体
 *
 * @method string getWorkSpaceId() 获取<p>工作空间 SerialId</p>
 * @method void setWorkSpaceId(string $WorkSpaceId) 设置<p>工作空间 SerialId</p>
 * @method string getWorkSpaceName() 获取<p>待修改的工作空间名称</p>
 * @method void setWorkSpaceName(string $WorkSpaceName) 设置<p>待修改的工作空间名称</p>
 * @method string getDescription() 获取<p>待修改的工作空间备注</p>
 * @method void setDescription(string $Description) 设置<p>待修改的工作空间备注</p>
 * @method array getReplaceTags() 获取<p>可替换标签</p>
 * @method void setReplaceTags(array $ReplaceTags) 设置<p>可替换标签</p>
 * @method array getDeleteTags() 获取<p>需删除标签</p>
 * @method void setDeleteTags(array $DeleteTags) 设置<p>需删除标签</p>
 */
class ModifyWorkSpaceRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间 SerialId</p>
     */
    public $WorkSpaceId;

    /**
     * @var string <p>待修改的工作空间名称</p>
     */
    public $WorkSpaceName;

    /**
     * @var string <p>待修改的工作空间备注</p>
     */
    public $Description;

    /**
     * @var array <p>可替换标签</p>
     */
    public $ReplaceTags;

    /**
     * @var array <p>需删除标签</p>
     */
    public $DeleteTags;

    /**
     * @param string $WorkSpaceId <p>工作空间 SerialId</p>
     * @param string $WorkSpaceName <p>待修改的工作空间名称</p>
     * @param string $Description <p>待修改的工作空间备注</p>
     * @param array $ReplaceTags <p>可替换标签</p>
     * @param array $DeleteTags <p>需删除标签</p>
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
        if (array_key_exists("WorkSpaceId",$param) and $param["WorkSpaceId"] !== null) {
            $this->WorkSpaceId = $param["WorkSpaceId"];
        }

        if (array_key_exists("WorkSpaceName",$param) and $param["WorkSpaceName"] !== null) {
            $this->WorkSpaceName = $param["WorkSpaceName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ReplaceTags",$param) and $param["ReplaceTags"] !== null) {
            $this->ReplaceTags = [];
            foreach ($param["ReplaceTags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->ReplaceTags, $obj);
            }
        }

        if (array_key_exists("DeleteTags",$param) and $param["DeleteTags"] !== null) {
            $this->DeleteTags = [];
            foreach ($param["DeleteTags"] as $key => $value){
                $obj = new DeletedTag();
                $obj->deserialize($value);
                array_push($this->DeleteTags, $obj);
            }
        }
    }
}
