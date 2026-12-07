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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 爆款复刻模特形象。
 *
 * @method string getGender() 获取<p>模特性别</p><p>枚举值：</p><ul><li>male： 男性。</li><li>female： 女性。</li><li>any： 任何性别。</li></ul>
 * @method void setGender(string $Gender) 设置<p>模特性别</p><p>枚举值：</p><ul><li>male： 男性。</li><li>female： 女性。</li><li>any： 任何性别。</li></ul>
 * @method string getAge() 获取<p>年龄段。</p><p>枚举值：</p><ul><li>teenager： 少年。</li><li>youth： 青年。</li><li>middle_aged： 中年。</li><li>senior： 老年。</li></ul>
 * @method void setAge(string $Age) 设置<p>年龄段。</p><p>枚举值：</p><ul><li>teenager： 少年。</li><li>youth： 青年。</li><li>middle_aged： 中年。</li><li>senior： 老年。</li></ul>
 * @method string getEthnicity() 获取<p>外观特征。</p><p>枚举值：</p><ul><li>caucasian： 高加索。</li><li>asian： 亚裔。</li><li>latino： 拉丁。</li><li>african： 非裔。</li><li>middle_eastern： 中东。</li></ul>
 * @method void setEthnicity(string $Ethnicity) 设置<p>外观特征。</p><p>枚举值：</p><ul><li>caucasian： 高加索。</li><li>asian： 亚裔。</li><li>latino： 拉丁。</li><li>african： 非裔。</li><li>middle_eastern： 中东。</li></ul>
 * @method string getBodyType() 获取<p>体型。</p><p>枚举值：</p><ul><li>slim： 苗条。</li><li>standard： 标准。</li><li>athletic： 运动型。</li><li>chubby： 圆润。</li></ul>
 * @method void setBodyType(string $BodyType) 设置<p>体型。</p><p>枚举值：</p><ul><li>slim： 苗条。</li><li>standard： 标准。</li><li>athletic： 运动型。</li><li>chubby： 圆润。</li></ul>
 * @method array getImages() 获取<p>人物图片文件信息。</p>
 * @method void setImages(array $Images) 设置<p>人物图片文件信息。</p>
 */
class CloneViralPersona extends AbstractModel
{
    /**
     * @var string <p>模特性别</p><p>枚举值：</p><ul><li>male： 男性。</li><li>female： 女性。</li><li>any： 任何性别。</li></ul>
     */
    public $Gender;

    /**
     * @var string <p>年龄段。</p><p>枚举值：</p><ul><li>teenager： 少年。</li><li>youth： 青年。</li><li>middle_aged： 中年。</li><li>senior： 老年。</li></ul>
     */
    public $Age;

    /**
     * @var string <p>外观特征。</p><p>枚举值：</p><ul><li>caucasian： 高加索。</li><li>asian： 亚裔。</li><li>latino： 拉丁。</li><li>african： 非裔。</li><li>middle_eastern： 中东。</li></ul>
     */
    public $Ethnicity;

    /**
     * @var string <p>体型。</p><p>枚举值：</p><ul><li>slim： 苗条。</li><li>standard： 标准。</li><li>athletic： 运动型。</li><li>chubby： 圆润。</li></ul>
     */
    public $BodyType;

    /**
     * @var array <p>人物图片文件信息。</p>
     */
    public $Images;

    /**
     * @param string $Gender <p>模特性别</p><p>枚举值：</p><ul><li>male： 男性。</li><li>female： 女性。</li><li>any： 任何性别。</li></ul>
     * @param string $Age <p>年龄段。</p><p>枚举值：</p><ul><li>teenager： 少年。</li><li>youth： 青年。</li><li>middle_aged： 中年。</li><li>senior： 老年。</li></ul>
     * @param string $Ethnicity <p>外观特征。</p><p>枚举值：</p><ul><li>caucasian： 高加索。</li><li>asian： 亚裔。</li><li>latino： 拉丁。</li><li>african： 非裔。</li><li>middle_eastern： 中东。</li></ul>
     * @param string $BodyType <p>体型。</p><p>枚举值：</p><ul><li>slim： 苗条。</li><li>standard： 标准。</li><li>athletic： 运动型。</li><li>chubby： 圆润。</li></ul>
     * @param array $Images <p>人物图片文件信息。</p>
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
        if (array_key_exists("Gender",$param) and $param["Gender"] !== null) {
            $this->Gender = $param["Gender"];
        }

        if (array_key_exists("Age",$param) and $param["Age"] !== null) {
            $this->Age = $param["Age"];
        }

        if (array_key_exists("Ethnicity",$param) and $param["Ethnicity"] !== null) {
            $this->Ethnicity = $param["Ethnicity"];
        }

        if (array_key_exists("BodyType",$param) and $param["BodyType"] !== null) {
            $this->BodyType = $param["BodyType"];
        }

        if (array_key_exists("Images",$param) and $param["Images"] !== null) {
            $this->Images = [];
            foreach ($param["Images"] as $key => $value){
                $obj = new CloneViralInputFileInfo();
                $obj->deserialize($value);
                array_push($this->Images, $obj);
            }
        }
    }
}
