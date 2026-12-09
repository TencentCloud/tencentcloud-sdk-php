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
 * CreateWorkSpace请求参数结构体
 *
 * @method string getWorkSpaceName() 获取<p>工作空间名称</p>
 * @method void setWorkSpaceName(string $WorkSpaceName) 设置<p>工作空间名称</p>
 * @method string getDescription() 获取<p>项目空间备注</p>
 * @method void setDescription(string $Description) 设置<p>项目空间备注</p>
 * @method array getTags() 获取<p>空间标签</p>
 * @method void setTags(array $Tags) 设置<p>空间标签</p>
 */
class CreateWorkSpaceRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间名称</p>
     */
    public $WorkSpaceName;

    /**
     * @var string <p>项目空间备注</p>
     */
    public $Description;

    /**
     * @var array <p>空间标签</p>
     */
    public $Tags;

    /**
     * @param string $WorkSpaceName <p>工作空间名称</p>
     * @param string $Description <p>项目空间备注</p>
     * @param array $Tags <p>空间标签</p>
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
        if (array_key_exists("WorkSpaceName",$param) and $param["WorkSpaceName"] !== null) {
            $this->WorkSpaceName = $param["WorkSpaceName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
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
