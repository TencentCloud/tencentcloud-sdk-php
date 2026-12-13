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
 * AIGC 生图任务的输出。
 *
 * @method array getFileInfos() 获取<p>AIGC 生图任务的输出文件信息。</p>
 * @method void setFileInfos(array $FileInfos) 设置<p>AIGC 生图任务的输出文件信息。</p>
 * @method AigcImageTaskUsage getUsage() 获取<p>AIGC 生图任务的用量。</p>
 * @method void setUsage(AigcImageTaskUsage $Usage) 设置<p>AIGC 生图任务的用量。</p>
 * @method AigcImageTaskSvgUsage getSvgUsage() 获取<p>AIGC 生图任务的AVG用量。</p>
 * @method void setSvgUsage(AigcImageTaskSvgUsage $SvgUsage) 设置<p>AIGC 生图任务的AVG用量。</p>
 */
class AigcImageTaskOutput extends AbstractModel
{
    /**
     * @var array <p>AIGC 生图任务的输出文件信息。</p>
     */
    public $FileInfos;

    /**
     * @var AigcImageTaskUsage <p>AIGC 生图任务的用量。</p>
     */
    public $Usage;

    /**
     * @var AigcImageTaskSvgUsage <p>AIGC 生图任务的AVG用量。</p>
     */
    public $SvgUsage;

    /**
     * @param array $FileInfos <p>AIGC 生图任务的输出文件信息。</p>
     * @param AigcImageTaskUsage $Usage <p>AIGC 生图任务的用量。</p>
     * @param AigcImageTaskSvgUsage $SvgUsage <p>AIGC 生图任务的AVG用量。</p>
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
        if (array_key_exists("FileInfos",$param) and $param["FileInfos"] !== null) {
            $this->FileInfos = [];
            foreach ($param["FileInfos"] as $key => $value){
                $obj = new AigcImageTaskOutputFileInfo();
                $obj->deserialize($value);
                array_push($this->FileInfos, $obj);
            }
        }

        if (array_key_exists("Usage",$param) and $param["Usage"] !== null) {
            $this->Usage = new AigcImageTaskUsage();
            $this->Usage->deserialize($param["Usage"]);
        }

        if (array_key_exists("SvgUsage",$param) and $param["SvgUsage"] !== null) {
            $this->SvgUsage = new AigcImageTaskSvgUsage();
            $this->SvgUsage->deserialize($param["SvgUsage"]);
        }
    }
}
