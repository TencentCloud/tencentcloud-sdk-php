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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 镜像敏感文件分类信息
 *
 * @method string getCategory() 获取<p>镜像敏感文件中文分类</p>
 * @method void setCategory(string $Category) 设置<p>镜像敏感文件中文分类</p>
 * @method string getCategoryEn() 获取<p>镜像敏感文件英文分类</p>
 * @method void setCategoryEn(string $CategoryEn) 设置<p>镜像敏感文件英文分类</p>
 */
class ImageSensitiveFileCategoryItem extends AbstractModel
{
    /**
     * @var string <p>镜像敏感文件中文分类</p>
     */
    public $Category;

    /**
     * @var string <p>镜像敏感文件英文分类</p>
     */
    public $CategoryEn;

    /**
     * @param string $Category <p>镜像敏感文件中文分类</p>
     * @param string $CategoryEn <p>镜像敏感文件英文分类</p>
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
        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("CategoryEn",$param) and $param["CategoryEn"] !== null) {
            $this->CategoryEn = $param["CategoryEn"];
        }
    }
}
